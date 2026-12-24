// ============================================================================
// Pawana Communication — Declarative Jenkins CI/CD Pipeline
// Target: CloudPanel / Linux VPS (PHP 8.2+ / Nginx or Apache / MySQL 8)
// Uses built-in withCredentials(sshUserPrivateKey) — no ssh-agent plugin needed
// ============================================================================

pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '10'))
        timeout(time: 10, unit: 'MINUTES')
    }

    parameters {
        string(
            name: 'SERVER_HOST',
            defaultValue: 'your-server-ip-or-domain',
            description: 'Target VPS / CloudPanel server IP or hostname'
        )
        string(
            name: 'SERVER_USER',
            defaultValue: '',
            description: 'Optional SSH username override (leave blank to use username from Jenkins credential)'
        )
        string(
            name: 'SERVER_PORT',
            defaultValue: '22',
            description: 'SSH port'
        )
        string(
            name: 'DEPLOY_PATH',
            defaultValue: '/home/pawana/htdocs/pawana.lk',
            description: 'Absolute site root path on the server (parent of public/)'
        )
        string(
            name: 'SSH_CREDENTIALS_ID',
            defaultValue: 'pawana-vps-ssh',
            description: 'Jenkins SSH Username with private key credential ID'
        )
        string(
            name: 'HEALTH_CHECK_URL',
            defaultValue: 'https://pawana.lk/',
            description: 'Public URL to verify HTTP 200 after deployment (leave blank to skip)'
        )
        booleanParam(
            name: 'RELOAD_PHP_FPM',
            defaultValue: false,
            description: 'Reload PHP-FPM service after deploy (requires passwordless sudo for php*-fpm)'
        )
    }

    stages {
        stage('Structure & Syntax Check') {
            steps {
                sh '''
                    set -euo pipefail

                    for dir in app config database public storage; do
                        if [ ! -d "$dir" ]; then
                            echo "ERROR: Required directory '$dir' is missing."
                            exit 1
                        fi
                    done

                    if command -v php >/dev/null 2>&1; then
                        echo "Running PHP syntax lint..."
                        find app config public index.php -type f -name "*.php" -print0 | xargs -0 -n1 php -l
                    else
                        echo "INFO: php CLI not installed on Jenkins container; remote PHP lint will run during deploy."
                    fi

                    if command -v node >/dev/null 2>&1; then
                        echo "Running JS syntax check..."
                        for js in public/assets/js/*.js; do
                            [ -f "$js" ] && node --check "$js"
                        done
                    fi
                '''
            }
        }

        stage('Deploy to Server') {
            steps {
                withCredentials([
                    sshUserPrivateKey(
                        credentialsId: params.SSH_CREDENTIALS_ID,
                        keyFileVariable: 'SSH_KEY_FILE',
                        usernameVariable: 'SSH_CRED_USER'
                    )
                ]) {
                    sh '''
                        set -euo pipefail

                        if [ -z "${SERVER_HOST}" ] || [ "${SERVER_HOST}" = "your-server-ip-or-domain" ]; then
                            echo "ERROR: Set the SERVER_HOST build parameter to your server IP or hostname."
                            exit 1
                        fi

                        TARGET_USER="${SERVER_USER:-$SSH_CRED_USER}"
                        REMOTE="${TARGET_USER}@${SERVER_HOST}"

                        # Normalize line endings & permissions on temporary SSH key copy
                        CLEAN_KEY="$(mktemp)"
                        trap 'rm -f "${CLEAN_KEY}"' EXIT
                        tr -d '\r' < "${SSH_KEY_FILE}" > "${CLEAN_KEY}"
                        printf '\n' >> "${CLEAN_KEY}"
                        chmod 600 "${CLEAN_KEY}"

                        if head -n 1 "${CLEAN_KEY}" | grep -q "PuTTY-User-Key-File"; then
                            echo "ERROR: Jenkins credential '${SSH_CREDENTIALS_ID}' contains a PuTTY (.ppk) key."
                            echo "Convert it in PuTTYgen (Conversions -> Export OpenSSH key) or generate an OpenSSH key with ssh-keygen."
                            exit 1
                        fi

                        SSH_ARGS=(-i "${CLEAN_KEY}" -p "${SERVER_PORT}" -o StrictHostKeyChecking=accept-new -o IdentitiesOnly=yes)
                        SITE_OWNER="$(echo "${DEPLOY_PATH}" | awk -F/ '{if ($2=="home" && $3!="") print $3}')"

                        echo "Testing SSH connection to ${REMOTE}..."
                        ssh "${SSH_ARGS[@]}" "${REMOTE}" "echo Connected as \$(whoami)"

                        echo "Deploying application files (preserving .env, uploads, and logs)..."
                        STAGE_DIR="/tmp/pawana_stage_${BUILD_NUMBER}"
                        tar -czf - \
                            --exclude='.git' \
                            --exclude='.github' \
                            --exclude='.vscode' \
                            --exclude='.idea' \
                            --exclude='.env' \
                            --exclude='.env.*' \
                            --exclude='Jenkinsfile' \
                            --exclude='runcmd.txt' \
                            --exclude='storage/logs/*.log' \
                            --exclude='public/assets/uploads/*' \
                            . | ssh "${SSH_ARGS[@]}" "${REMOTE}" "rm -rf '${STAGE_DIR}' && mkdir -p '${STAGE_DIR}' && tar -xzf - -C '${STAGE_DIR}'"

                        ssh "${SSH_ARGS[@]}" "${REMOTE}" bash -s <<EOF
                            set -euo pipefail
                            RUN_AS=""
                            if [ ! -w "${DEPLOY_PATH}" ] && [ "\$(id -u)" -ne 0 ]; then
                                if sudo -n true 2>/dev/null; then
                                    RUN_AS="sudo -n"
                                fi
                            fi

                            \${RUN_AS} mkdir -p "${DEPLOY_PATH}" "${DEPLOY_PATH}/public/assets/uploads" "${DEPLOY_PATH}/storage/logs"

                            if command -v rsync >/dev/null 2>&1; then
                                \${RUN_AS} rsync -a --delete --omit-dir-times \
                                    --exclude='.env' \
                                    --exclude='.env.*' \
                                    --exclude='storage/logs/*.log' \
                                    --exclude='public/assets/uploads/*' \
                                    "${STAGE_DIR}/" "${DEPLOY_PATH}/"
                            else
                                \${RUN_AS} cp -a "${STAGE_DIR}/." "${DEPLOY_PATH}/"
                            fi
                            rm -rf "${STAGE_DIR}"

                            cd "${DEPLOY_PATH}"
                            if command -v php >/dev/null 2>&1; then
                                find app config public index.php -type f -name "*.php" -print0 | xargs -0 -n1 php -l >/dev/null
                                echo "Remote PHP syntax check passed."
                            fi

                            \${RUN_AS} find "${DEPLOY_PATH}" -type d -exec chmod 755 {} +
                            \${RUN_AS} find "${DEPLOY_PATH}" -type f -exec chmod 644 {} +
                            \${RUN_AS} chmod 775 "${DEPLOY_PATH}/public/assets/uploads" "${DEPLOY_PATH}/storage/logs"

                            if [ -n "${SITE_OWNER}" ] && id "${SITE_OWNER}" >/dev/null 2>&1 && [ "\$(whoami)" != "${SITE_OWNER}" ]; then
                                \${RUN_AS} chown -R "${SITE_OWNER}:${SITE_OWNER}" "${DEPLOY_PATH}"
                            fi

                            if [ ! -f "${DEPLOY_PATH}/.env" ]; then
                                echo "WARNING: ${DEPLOY_PATH}/.env does not exist yet. Copy .env.example and set live DB credentials."
                            fi
EOF
                    '''
                }
            }
        }

        stage('Reload Services') {
            when {
                expression { return params.RELOAD_PHP_FPM }
            }
            steps {
                withCredentials([
                    sshUserPrivateKey(
                        credentialsId: params.SSH_CREDENTIALS_ID,
                        keyFileVariable: 'SSH_KEY_FILE',
                        usernameVariable: 'SSH_CRED_USER'
                    )
                ]) {
                    sh '''
                        set -euo pipefail
                        CLEAN_KEY="$(mktemp)"
                        trap 'rm -f "${CLEAN_KEY}"' EXIT
                        tr -d '\r' < "${SSH_KEY_FILE}" > "${CLEAN_KEY}"
                        printf '\n' >> "${CLEAN_KEY}"
                        chmod 600 "${CLEAN_KEY}"

                        TARGET_USER="${SERVER_USER:-$SSH_CRED_USER}"
                        ssh -i "${CLEAN_KEY}" -p "${SERVER_PORT}" -o StrictHostKeyChecking=accept-new -o IdentitiesOnly=yes "${TARGET_USER}@${SERVER_HOST}" '
                            for svc in php8.3-fpm php8.2-fpm php8.1-fpm; do
                                if systemctl list-units --type=service --all | grep -q "${svc}"; then
                                    sudo -n systemctl reload "${svc}" && echo "Reloaded ${svc}" || true
                                    break
                                fi
                            done
                        '
                    '''
                }
            }
        }

        stage('Health Check') {
            when {
                expression { return params.HEALTH_CHECK_URL?.trim() }
            }
            steps {
                sh '''
                    set -euo pipefail
                    echo "Checking ${HEALTH_CHECK_URL}..."
                    BODY=$(curl -fsSL --max-time 15 "${HEALTH_CHECK_URL}")
                    if echo "$BODY" | grep -qiE "We are experiencing a temporary issue|Fatal error|Parse error"; then
                        echo "ERROR: Application error detected in response!"
                        exit 1
                    fi
                    echo "Health check passed (HTTP 200 OK)."
                '''
            }
        }
    }

    post {
        success {
            echo "Deployment to ${params.SERVER_HOST}:${params.DEPLOY_PATH} succeeded."
        }
        failure {
            echo "Deployment failed. Check Jenkins console log and ${params.DEPLOY_PATH}/storage/logs/app.log on the server."
        }
    }
}
