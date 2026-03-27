<?php
function backupDatabase() {
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'erp_clinica';
    $backup_dir = __DIR__ . '/../backups/';
    
    // Crear directorio si no existe
    if (!file_exists($backup_dir)) {
        mkdir($backup_dir, 0777, true);
    }
    
    $backup_file = $backup_dir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Ruta a mysqldump en XAMPP (Windows)
    $mysqlDumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
    
    $command = "\"$mysqlDumpPath\" --user=$db_user --password=$db_pass $db_name > \"$backup_file\"";
    
    system($command, $output);
    
    if (file_exists($backup_file) && filesize($backup_file) > 0) {
        return $backup_file;
    } else {
        return false;
    }
}
?>