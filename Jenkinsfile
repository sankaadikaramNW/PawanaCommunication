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
            defaultValue: '130.210.18.73',
            description: 'Target VPS / CloudPanel server IP or hostname'
        )
        string(
            name: 'SERVER_USER',
            defaultValue: 'ubuntu',
            description: 'SSH username on the target server (leave blank to use credential username)'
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
                sh '''#!/usr/bin/env bash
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
                        passphraseVariable: 'SSH_KEY_PASSPHRASE',
                        usernameVariable: 'SSH_CRED_USER'
                    )
                ]) {
                    sh '''#!/usr/bin/env bash
                        set -euo pipefail

                        SERVER_HOST_TRIMMED="$(printf '%s' "${SERVER_HOST}" | xargs)"
                        if [ -z "${SERVER_HOST_TRIMMED}" ] || [ "${SERVER_HOST_TRIMMED}" = "your-server-ip-or-domain" ]; then
                            echo "ERROR: Set the SERVER_HOST build parameter to your server IP or hostname."
                            exit 1
                        fi

                        TARGET_USER="$(printf '%s' "${SERVER_USER:-${SSH_CRED_USER:-}}" | xargs)"
                        if [ -z "${TARGET_USER}" ] || [ "${TARGET_USER}" = "${SERVER_HOST_TRIMMED}" ]; then
                            echo "ERROR: Invalid SSH username '${TARGET_USER}'. Set SERVER_USER (e.g. ubuntu) or fix credential '${SSH_CREDENTIALS_ID}'."
                            exit 1
                        fi

                        REMOTE="${TARGET_USER}@${SERVER_HOST_TRIMMED}"

                        # Normalize line endings & permissions on temporary SSH key copy
                        CLEAN_KEY="$(mktemp)"
                        ASKPASS_SCRIPT=""
                        cleanup() {
                            rm -f "${CLEAN_KEY}" "${ASKPASS_SCRIPT}"
                        }
                        trap cleanup EXIT

                        tr -d '\\r' < "${SSH_KEY_FILE}" > "${CLEAN_KEY}"
                        printf '\\n' >> "${CLEAN_KEY}"
                        chmod 600 "${CLEAN_KEY}"

                        if head -n 1 "${CLEAN_KEY}" | grep -q "PuTTY-User-Key-File"; then
                            echo "ERROR: Jenkins credential '${SSH_CREDENTIALS_ID}' contains a PuTTY (.ppk) key."
                            echo "Convert it in PuTTYgen (Conversions -> Export OpenSSH key) or generate an OpenSSH key with ssh-keygen."
                            exit 1
                        fi

                        if ! grep -q "BEGIN .*PRIVATE KEY" "${CLEAN_KEY}" || ! grep -q "END .*PRIVATE KEY" "${CLEAN_KEY}"; then
                            echo "ERROR: Credential '${SSH_CREDENTIALS_ID}' is not a valid PEM/OpenSSH private key (missing BEGIN/END PRIVATE KEY lines, or a public key was pasted)."
                            exit 1
                        fi

                        # Support passphrase-protected keys non-interactively via SSH_ASKPASS
                        if [ -n "${SSH_KEY_PASSPHRASE:-}" ]; then
                            ASKPASS_SCRIPT="$(mktemp)"
                            cat > "${ASKPASS_SCRIPT}" <<'ASKPASS'
#!/usr/bin/env sh
printf '%s\\n' "${SSH_KEY_PASSPHRASE}"
ASKPASS
                            chmod 700 "${ASKPASS_SCRIPT}"
                            export SSH_ASKPASS="${ASKPASS_SCRIPT}"
                            export SSH_ASKPASS_REQUIRE="force"
                            export DISPLAY="dummy:0"
                        fi

                        if ! ssh-keygen -l -f "${CLEAN_KEY}" >/dev/null 2>&1; then
                            echo "ERROR: OpenSSH cannot parse '${SSH_CREDENTIALS_ID}'. Re-paste the full OpenSSH private key or generate a new key with: ssh-keygen -t ed25519 -N '' -f ~/.ssh/jenkins_deploy"
                            exit 1
                        fi

                        SSH_ARGS=(-i "${CLEAN_KEY}" -p "${SERVER_PORT}" -o StrictHostKeyChecking=accept-new -o IdentitiesOnly=yes)
                        SITE_OWNER="$(echo "${DEPLOY_PATH}" | awk -F/ '{if ($2=="home" && $3!="") print $3}')"

                        echo "Testing SSH connection to ${REMOTE}..."
                        ssh "${SSH_ARGS[@]}" "${REMOTE}" 'echo "Connected as $(whoami)"'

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

                        ssh "${SSH_ARGS[@]}" "${REMOTE}" bash -s -- "${DEPLOY_PATH}" "${STAGE_DIR}" "${SITE_OWNER}" <<'REMOTE_EOF'
                            set -euo pipefail
                            TARGET_DIR="$1"
                            STAGE_TMP="$2"
                            OWNER_USER="$3"

                            RUN_AS=""
                            if [ ! -w "${TARGET_DIR}" ] && [ "$(id -u)" -ne 0 ]; then
                                if sudo -n true 2>/dev/null; then
                                    RUN_AS="sudo -n"
                                fi
                            fi

                            ${RUN_AS} mkdir -p "${TARGET_DIR}" "${TARGET_DIR}/public/assets/uploads" "${TARGET_DIR}/storage/logs"

                            if command -v rsync >/dev/null 2>&1; then
                                ${RUN_AS} rsync -a --delete --omit-dir-times \
                                    --exclude='.env' \
                                    --exclude='.env.*' \
                                    --exclude='storage/logs/*.log' \
                                    --exclude='public/assets/uploads/*' \
                                    "${STAGE_TMP}/" "${TARGET_DIR}/"
                            else
                                ${RUN_AS} cp -a "${STAGE_TMP}/." "${TARGET_DIR}/"
                            fi
                            rm -rf "${STAGE_TMP}"

                            if command -v php >/dev/null 2>&1; then
                                ${RUN_AS} find "${TARGET_DIR}/app" "${TARGET_DIR}/config" "${TARGET_DIR}/public" "${TARGET_DIR}/index.php" -type f -name "*.php" -print0 | xargs -0 -n1 ${RUN_AS} php -l >/dev/null
                                echo "Remote PHP syntax check passed."
                            fi

                            ${RUN_AS} find "${TARGET_DIR}" -type d -exec chmod 755 {} +
                            ${RUN_AS} find "${TARGET_DIR}" -type f -exec chmod 644 {} +
                            ${RUN_AS} chmod 775 "${TARGET_DIR}/public/assets/uploads" "${TARGET_DIR}/storage/logs"

                            if [ -n "${OWNER_USER}" ] && id "${OWNER_USER}" >/dev/null 2>&1 && [ "$(whoami)" != "${OWNER_USER}" ]; then
                                ${RUN_AS} chown -R "${OWNER_USER}:${OWNER_USER}" "${TARGET_DIR}"
                            fi

                            if ! ${RUN_AS} test -f "${TARGET_DIR}/.env"; then
                                echo "WARNING: ${TARGET_DIR}/.env does not exist yet. Copy .env.example and set live DB credentials."
                            fi
REMOTE_EOF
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
                        passphraseVariable: 'SSH_KEY_PASSPHRASE',
                        usernameVariable: 'SSH_CRED_USER'
                    )
                ]) {
                    sh '''#!/usr/bin/env bash
                        set -euo pipefail

                        SERVER_HOST_TRIMMED="$(printf '%s' "${SERVER_HOST}" | xargs)"
                        TARGET_USER="$(printf '%s' "${SERVER_USER:-${SSH_CRED_USER:-}}" | xargs)"
                        if [ -z "${SERVER_HOST_TRIMMED}" ] || [ -z "${TARGET_USER}" ] || [ "${TARGET_USER}" = "${SERVER_HOST_TRIMMED}" ]; then
                            echo "ERROR: Invalid SERVER_HOST or SSH username for Reload Services."
                            exit 1
                        fi

                        CLEAN_KEY="$(mktemp)"
                        ASKPASS_SCRIPT=""
                        cleanup() {
                            rm -f "${CLEAN_KEY}" "${ASKPASS_SCRIPT}"
                        }
                        trap cleanup EXIT
                        tr -d '\\r' < "${SSH_KEY_FILE}" > "${CLEAN_KEY}"
                        printf '\\n' >> "${CLEAN_KEY}"
                        chmod 600 "${CLEAN_KEY}"

                        if [ -n "${SSH_KEY_PASSPHRASE:-}" ]; then
                            ASKPASS_SCRIPT="$(mktemp)"
                            cat > "${ASKPASS_SCRIPT}" <<'ASKPASS'
#!/usr/bin/env sh
printf '%s\\n' "${SSH_KEY_PASSPHRASE}"
ASKPASS
                            chmod 700 "${ASKPASS_SCRIPT}"
                            export SSH_ASKPASS="${ASKPASS_SCRIPT}"
                            export SSH_ASKPASS_REQUIRE="force"
                            export DISPLAY="dummy:0"
                        fi

                        ssh -i "${CLEAN_KEY}" -p "${SERVER_PORT}" -o StrictHostKeyChecking=accept-new -o IdentitiesOnly=yes "${TARGET_USER}@${SERVER_HOST_TRIMMED}" '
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
                sh '''#!/usr/bin/env bash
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
