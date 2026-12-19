#!/usr/bin/env bash
# ==============================================================================
# Skrip Cadangan Harian & Mingguan Database MySQL/MariaDB — Portal HMIF ITATS
# STATUS: UNVERIFIED (butuh server) — belum diuji di shell Linux + mysqldump nyata.
#
# Prinsip keamanan:
#   - TIDAK ADA kata sandi database di dalam skrip maupun argumen CLI.
#   - Kredensial dibaca dari berkas opsi MySQL khusus (chmod 600), mis. ~/.my.cnf:
#       [client]
#       host=127.0.0.1
#       user=<USER_BACKUP_READONLY>
#       password=<SANDI_KUAT>
#
# Retensi:
#   - 14 cadangan harian  (<BACKUP_ROOT>/daily/)
#   -  8 cadangan mingguan (<BACKUP_ROOT>/weekly/, setiap hari Minggu)
# ==============================================================================

set -euo pipefail
umask 077

MYSQL_DEFAULTS_FILE="${MYSQL_DEFAULTS_FILE:-/etc/hmif-itats/my-backup.cnf}"
DB_NAME="${DB_NAME:-hmif_itats}"
BACKUP_ROOT="${BACKUP_ROOT:-/var/backups/hmif-itats}"
DAILY_DIR="${BACKUP_ROOT}/daily"
WEEKLY_DIR="${BACKUP_ROOT}/weekly"
TIMESTAMP="$(date +%Y-%m-%d_%H%M%S)"
DAY_OF_WEEK="$(date +%u)" # 7 = Minggu

if [[ ! -r "${MYSQL_DEFAULTS_FILE}" ]]; then
    echo "ERROR: Berkas opsi MySQL tidak ditemukan atau tidak terbaca: ${MYSQL_DEFAULTS_FILE}" >&2
    exit 1
fi

mkdir -p "${DAILY_DIR}" "${WEEKLY_DIR}"

DAILY_FILE="${DAILY_DIR}/${DB_NAME}_${TIMESTAMP}.sql.gz"
TMP_FILE="${DAILY_FILE}.tmp"

mysqldump \
    --defaults-extra-file="${MYSQL_DEFAULTS_FILE}" \
    --single-transaction \
    --quick \
    --routines \
    --triggers \
    --hex-blob \
    --default-character-set=utf8mb4 \
    "${DB_NAME}" | gzip -9 > "${TMP_FILE}"

# Pastikan arsip valid dan tidak kosong sebelum dipindahkan ke nama akhir
gzip -t "${TMP_FILE}"
mv "${TMP_FILE}" "${DAILY_FILE}"

# Simpan salinan mingguan setiap hari Minggu
if [[ "${DAY_OF_WEEK}" == "7" ]]; then
    cp -p "${DAILY_FILE}" "${WEEKLY_DIR}/${DB_NAME}_weekly_${TIMESTAMP}.sql.gz"
fi

# Retensi: 14 cadangan harian terbaru dan 8 cadangan mingguan terbaru
mapfile -t OLD_DAILY < <(ls -1t "${DAILY_DIR}/${DB_NAME}_"*.sql.gz 2>/dev/null | tail -n +15 || true)
if (( ${#OLD_DAILY[@]} > 0 )); then
    rm -f -- "${OLD_DAILY[@]}"
fi

mapfile -t OLD_WEEKLY < <(ls -1t "${WEEKLY_DIR}/${DB_NAME}_weekly_"*.sql.gz 2>/dev/null | tail -n +9 || true)
if (( ${#OLD_WEEKLY[@]} > 0 )); then
    rm -f -- "${OLD_WEEKLY[@]}"
fi

echo "OK: Cadangan tersimpan di ${DAILY_FILE}"
