#!/usr/bin/env bash
set -euo pipefail

: "${SONAR_HOST_URL:=http://localhost:9000}"
: "${SONAR_TOKEN:?Set SONAR_TOKEN before running this script}"

sonar-scanner \
  -Dsonar.host.url="${SONAR_HOST_URL}" \
  -Dsonar.token="${SONAR_TOKEN}"
