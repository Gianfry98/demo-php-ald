# sonar-php-demo

Progetto PHP minimale per testare SonarQube con SonarScanner CLI.

## Struttura

```text
public/index.php
src/Calculator.php
src/Greeter.php
tests/CalculatorTest.php
tests/GreeterTest.php
composer.json
phpunit.xml
sonar-project.properties
```

## Esecuzione locale

Installa le dipendenze:

```bash
composer install
```

Esegui i test:

```bash
vendor/bin/phpunit
```

Esegui SonarScanner CLI:

```bash
export SONAR_HOST_URL=http://localhost:9000
export SONAR_TOKEN=<token-sonarqube>

sonar-scanner \
  -Dsonar.host.url="$SONAR_HOST_URL" \
  -Dsonar.token="$SONAR_TOKEN"
```

## Esecuzione da Jenkins

Con il plugin SonarQube configurato in Jenkins:

```groovy
stage('SonarQube PHP Scan') {
    steps {
        dir('sonar-php-demo') {
            withSonarQubeEnv('local-sonar-server') {
                sh """
                    set -e

                    sonar-scanner \
                      -Dsonar.host.url="$SONAR_HOST_URL" \
                      -Dsonar.token="$SONAR_AUTH_TOKEN"
                """
            }
        }
    }
}
```

## Coverage opzionale

Per importare coverage e report test in SonarQube, devi generare prima i report:

```bash
composer run test:coverage
```

Poi decommenta queste righe in `sonar-project.properties`:

```properties
sonar.php.coverage.reportPaths=coverage.xml
sonar.php.tests.reportPath=junit.xml
```

La coverage PHP richiede un driver come Xdebug o PCOV.
