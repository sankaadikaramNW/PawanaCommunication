// ============================================================================
// Pawana Communication — Declarative Jenkins CI/CD Pipeline
// Target: CloudPanel / Linux VPS (PHP 8.2+ / Nginx or Apache / MySQL 8)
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
            defaultValue: 'pawana-sanka',
            description: 'SSH / CloudPanel site system user (e.g., site user or deploy user)'
        )
        string(
            name: 'SERVER_PORT',
            defaultValue: '22',
            description: 'SSH port'
        )
        string(
            name: 'DEPLOY_PATH',
            defaultValue: '/home/pawana-sanka/htdocs/pawana.sanka.com.lk',
            description: 'Absolute site root path on the server (parent of public/)'
        )
        string(
            name: 'SSH_CREDENTIALS_ID',
            defaultValue: 'pawana-vps-ssh',
            description: 'Jenkins SSH Username with private key credential ID'
        )
        string(
            name: 'HEALTH_CHECK_URL',
            defaultValue: 'https://pawana.sanka.com.lk/',
            description: 'Public URL to verify HTTP 200 after deployment (leave blank to skip)'
        )
        booleanParam(
            name: 'RELOAD_PHP_FPM',
            defaultValue: false,
            description: 'Reload PHP-FPM service after deploy (requires passwordless sudo for php*-fpm)'
        )
    }

    environment {
        SSH_OPTS = "-p ${params.SERVER_PORT} -o StrictHostKeyChecking=accept-new"
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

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
                        echo "WARNING: php CLI not found on Jenkins agent; skipping local php -l."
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
                sshagent(credentials: [params.SSH_CREDENTIALS_ID]) {
                    sh '''
                        set -euo pipefail

                        REMOTE="${SERVER_USER}@${SERVER_HOST}"

                        echo "Preparing remote directories..."
                        ssh ${SSH_OPTS} "${REMOTE}" "mkdir -p '${DEPLOY_PATH}' '${DEPLOY_PATH}/public/assets/uploads' '${DEPLOY_PATH}/storage/logs'"

                        echo "Syncing application files (preserving .env, uploads, and logs)..."
                        rsync -az --delete --omit-dir-times \
                            --exclude='.git/' \
                            --exclude='.github/' \
                            --exclude='.vscode/' \
                            --exclude='.idea/' \
                            --exclude='.env' \
                            --exclude='.env.*' \
                            --exclude='Jenkinsfile' \
                            --exclude='runcmd.txt' \
                            --exclude='storage/logs/*.log' \
                            --exclude='public/assets/uploads/*' \
                            -e "ssh ${SSH_OPTS}" \
                            ./ "${REMOTE}:${DEPLOY_PATH}/"

                        echo "Validating PHP syntax on remote server & setting permissions..."
                        ssh ${SSH_OPTS} "${REMOTE}" bash -s <<EOF
                            set -euo pipefail
                            cd "${DEPLOY_PATH}"

                            if command -v php >/dev/null 2>&1; then
                                find app config public index.php -type f -name "*.php" -print0 | xargs -0 -n1 php -l >/dev/null
                            fi

                            find "${DEPLOY_PATH}" -type d -exec chmod 755 {} +
                            find "${DEPLOY_PATH}" -type f -exec chmod 644 {} +
                            chmod 775 "${DEPLOY_PATH}/public/assets/uploads" "${DEPLOY_PATH}/storage/logs"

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
                sshagent(credentials: [params.SSH_CREDENTIALS_ID]) {
                    sh '''
                        set -euo pipefail
                        ssh ${SSH_OPTS} "${SERVER_USER}@${SERVER_HOST}" '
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
