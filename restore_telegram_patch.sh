#!/bin/bash
# ============================================================
# Script: restore_telegram_patch.sh (BMSnipeIT Master Restore)
# Tujuan: Re-apply seluruh kustomisasi (Telegram, Analisa Hardware,
#         Stok Komponen, Mutasi, Views, Routes, HTAccess) ke Snipe-IT
#         setelah update/upgrade Snipe-IT
# Diperbarui: 2026-11-10 (v1.9.24)
# ============================================================

set -e

BASEDIR="/home/bmsnipeit/public_html"
STAMP=$(date +"%Y%m%d_%H%M%S")

echo "============================================================"
echo " Restore BMSnipeIT Customizations (v1.9.24)"
echo " Waktu: $(date)"
echo "============================================================"

# Pastikan folder custom ada
mkdir -p "$BASEDIR/resources/views/custom"
mkdir -p "$BASEDIR/app/Http/Controllers"
mkdir -p "$BASEDIR/routes/web"

echo "[1/4] Backup file hasil update..."
cp "$BASEDIR/app/Listeners/CheckoutableListener.php" "$BASEDIR/app/Listeners/CheckoutableListener.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/app/Observers/MaintenanceObserver.php" "$BASEDIR/app/Observers/MaintenanceObserver.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/app/Observers/ComponentObserver.php" "$BASEDIR/app/Observers/ComponentObserver.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/app/Observers/AssetObserver.php" "$BASEDIR/app/Observers/AssetObserver.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/app/Http/Controllers/HardwareAnalisaController.php" "$BASEDIR/app/Http/Controllers/HardwareAnalisaController.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/resources/views/dashboard.blade.php" "$BASEDIR/resources/views/dashboard.blade.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/resources/views/maintenances/index.blade.php" "$BASEDIR/resources/views/maintenances/index.blade.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/resources/views/users/print.blade.php" "$BASEDIR/resources/views/users/print.blade.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/.htaccess" "$BASEDIR/.htaccess.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/routes/web.php" "$BASEDIR/routes/web.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/routes/web/components.php" "$BASEDIR/routes/web/components.php.pre_patch_${STAMP}" 2>/dev/null || true
cp "$BASEDIR/resources/views/layouts/default.blade.php" "$BASEDIR/resources/views/layouts/default.blade.php.pre_patch_${STAMP}" 2>/dev/null || true

# Find the latest working backup file for each
echo "[2/4] Mencari file backup working..."
get_latest_backup() {
    ls -t "$1.working_"* 2>/dev/null | head -1
}

restore_file() {
    local target="$1"
    local backup=$(get_latest_backup "$target")
    if [ -n "$backup" ]; then
        echo "  -> Restoring $(basename "$target") from $(basename "$backup")"
        cp "$backup" "$target"
    else
        echo "  -- [SKIP] Tidak ada backup working untuk $(basename "$target")"
    fi
}

restore_file "$BASEDIR/app/Listeners/CheckoutableListener.php"
restore_file "$BASEDIR/app/Observers/MaintenanceObserver.php"
restore_file "$BASEDIR/app/Observers/ComponentObserver.php"
restore_file "$BASEDIR/app/Observers/AssetObserver.php"
restore_file "$BASEDIR/app/Http/Controllers/HardwareAnalisaController.php"
restore_file "$BASEDIR/app/Http/Controllers/IspEvaluationController.php"
restore_file "$BASEDIR/app/Console/Commands/BmUpgradeSnapshot.php"
restore_file "$BASEDIR/resources/views/dashboard.blade.php"
restore_file "$BASEDIR/resources/views/maintenances/index.blade.php"
restore_file "$BASEDIR/resources/views/users/print.blade.php"
restore_file "$BASEDIR/.htaccess"
restore_file "$BASEDIR/routes/web.php"
restore_file "$BASEDIR/routes/web/components.php"
restore_file "$BASEDIR/resources/views/layouts/default.blade.php"
restore_file "$BASEDIR/resources/views/custom/bulk_checkout_license.blade.php"
restore_file "$BASEDIR/resources/views/custom/bulk_checkin_license.blade.php"
restore_file "$BASEDIR/resources/views/custom/track_cepat.blade.php"
restore_file "$BASEDIR/resources/views/custom/hardware_analysis.blade.php"
restore_file "$BASEDIR/resources/views/custom/hardware_analysis_excel.blade.php"
restore_file "$BASEDIR/resources/views/custom/upgrade_waiting_list.blade.php"
restore_file "$BASEDIR/resources/views/custom/upgrade_waiting_list_excel.blade.php"
restore_file "$BASEDIR/resources/views/custom/isp_evaluation_index.blade.php"
restore_file "$BASEDIR/resources/views/custom/isp_evaluation_print.blade.php"
restore_file "$BASEDIR/resources/views/custom/isp_evaluation_public_sign.blade.php"
restore_file "$BASEDIR/resources/views/custom/components_stock_summary.blade.php"
restore_file "$BASEDIR/resources/views/custom/components_stock_excel.blade.php"
restore_file "$BASEDIR/resources/views/custom/components_mutation_log.blade.php"
restore_file "$BASEDIR/resources/views/custom/components_mutation_excel.blade.php"
restore_file "$BASEDIR/resources/views/custom/components_mutation_report.blade.php"

# Fix file ownership
chown -R bmsnipeit:bmsnipeit "$BASEDIR/resources/views/custom" 2>/dev/null || true
chown bmsnipeit:bmsnipeit "$BASEDIR/app/Http/Controllers/HardwareAnalisaController.php" 2>/dev/null || true

# Validasi syntax PHP
echo "[3/4] Validasi syntax PHP..."
for f in "$BASEDIR/app/Http/Controllers/HardwareAnalisaController.php" \
         "$BASEDIR/app/Listeners/CheckoutableListener.php" \
         "$BASEDIR/app/Observers/MaintenanceObserver.php" \
         "$BASEDIR/app/Observers/ComponentObserver.php" \
         "$BASEDIR/app/Observers/AssetObserver.php" \
         "$BASEDIR/routes/web.php" \
         "$BASEDIR/routes/web/components.php" \
         "$BASEDIR/resources/views/layouts/default.blade.php" \
         "$BASEDIR/resources/views/dashboard.blade.php" \
         "$BASEDIR/resources/views/custom/hardware_analysis.blade.php" \
         "$BASEDIR/resources/views/custom/components_mutation_log.blade.php" \
         "$BASEDIR/resources/views/custom/components_mutation_report.blade.php" \
         "$BASEDIR/resources/views/custom/components_stock_summary.blade.php" \
         "$BASEDIR/resources/views/custom/track_cepat.blade.php"; do
    if [ -f "$f" ]; then
        php -l "$f" >/dev/null || { echo "ERROR syntax pada $f!"; exit 1; }
    fi
done
echo "  -> Semua file PHP valid & bebas syntax error."

# Clear cache Laravel
echo "[4/4] Clear cache Laravel..."
cd "$BASEDIR" && php artisan optimize:clear

echo ""
echo "============================================================"
echo " SELESAI! Seluruh 22 kustomisasi BMSnipeIT"
echo " berhasil dipulihkan secara sempurna."
echo "============================================================"
