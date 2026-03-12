pipeline {
    agent any

    environment {
        DOCKER_IMAGE = "jigar/vf-laravel"
        DB_CONNECTION = "sqlite"
        DB_DATABASE = ":memory:"
    }

    stages {
        stage('Preparation') {
            steps {
                echo 'Installing Dependencies...'
                sh 'composer install --no-interaction --prefer-dist --optimize-autoloader'
                sh 'npm install'
                sh 'npm run build'
            }
        }

        stage('Static Analysis') {
            steps {
                script {
                    echo 'Scanning with SonarQube...'
                    // Requires SonarQube Jenkins Plugin
                    // withSonarQubeEnv('SonarQube') {
                    //     sh 'sonar-scanner'
                    // }
                }
            }
        }

        stage('Testing') {
            steps {
                echo 'Running Unit & Feature Tests...'
                sh 'php artisan test --parallel'
            }
        }

        stage('Build Docker Image') {
            steps {
                echo 'Building Production Docker Image...'
                sh "docker build -t ${DOCKER_IMAGE}:${BUILD_NUMBER} ."
                sh "docker tag ${DOCKER_IMAGE}:${BUILD_NUMBER} ${DOCKER_IMAGE}:latest"
            }
        }

        stage('Deploy') {
            when {
                branch 'main'
            }
            steps {
                echo 'Deploying to Staging/Production...'
                // Example: Remote SSH command to pull and restart
                // sh 'ssh user@server "cd /app && docker-compose pull && docker-compose up -d"'
            }
        }
    }

    post {
        always {
            cleanWs()
        }
        failure {
            echo 'Pipeline failed! Check logs.'
        }
    }
}
