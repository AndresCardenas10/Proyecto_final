<?php
/**
 * Sistema de cancelación automática de reservas inactivas
 */

include_once 'db.php';

class AutoCancelSystem {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    public function cancelarReservasInactivas() {
        // Cancelar reservas pendientes con más de 24 horas sin confirmar
        $limiteTiempo = date('Y-m-d H:i:s', strtotime('-24 hours'));
        
        $sql = "UPDATE reservas 
                SET estado = 'cancelada', 
                    notas = CONCAT(IFNULL(notas, ''), ' [Cancelada automáticamente por inactividad]')
                WHERE estado = 'pendiente' 
                AND created_at < ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$limiteTiempo]);
        $afectadas = $stmt->rowCount();
        
        error_log("AutoCancel: " . $afectadas . " reservas canceladas por inactividad");
        return $afectadas;
    }
    
    public function enviarRecordatorios() {
        // Enviar recordatorios 2 horas antes de la cita
        $horaLimite = date('Y-m-d H:i:s', strtotime('+2 hours'));
        
        $sql = "SELECT r.*, c.nombre as cliente_nombre, c.telefono, s.nombre as servicio_nombre
                FROM reservas r
                JOIN usuarios c ON r.cliente_id = c.id
                JOIN servicios s ON r.servicio_id = s.id
                WHERE r.estado IN ('pendiente', 'confirmada')
                AND CONCAT(r.fecha, ' ', r.hora) <= ?
                AND r.recordatorio_enviado = 0";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$horaLimite]);
        $reservas = $stmt->fetchAll();
        
        foreach ($reservas as $reserva) {
            $this->enviarRecordatorio($reserva);
        }
        
        return count($reservas);
    }
    
    private function enviarRecordatorio($reserva) {
        // Aquí integrarías con WhatsApp API o Email
        $mensaje = "Recordatorio: Tienes cita para " . $reserva['servicio_nombre'] . 
                   " hoy a las " . $reserva['hora'] . ". ¡Te esperamos!";
        
        // Marcar como recordatorio enviado
        $sql = "UPDATE reservas SET recordatorio_enviado = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$reserva['id']]);
        
        error_log("Recordatorio enviado para reserva: " . $reserva['id']);
    }
}

// Ejecutar automáticamente (puedes llamar este script desde cron job)
// $autoCancel = new AutoCancelSystem();
// $autoCancel->cancelarReservasInactivas();
// $autoCancel->enviarRecordatorios();
?>