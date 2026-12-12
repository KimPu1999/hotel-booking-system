<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Additive PostgreSQL indexes for the high-traffic access paths already
     * used by the booking, payment, notification, and support controllers.
     * IF NOT EXISTS keeps this safe when an equivalent index was provisioned.
     */
    public function up(): void
    {
        $indexes = [
            'CREATE INDEX IF NOT EXISTS reservations_customer_created_idx ON reservations (customer_id, created_at DESC)',
            'CREATE INDEX IF NOT EXISTS reservations_hotel_status_checkin_idx ON reservations (hotel_id, status, check_in_date)',
            'CREATE INDEX IF NOT EXISTS reservation_rooms_reservation_idx ON reservation_rooms (reservation_id)',
            'CREATE INDEX IF NOT EXISTS room_inventory_room_date_idx ON room_type_daily_inventory (room_type_id, inventory_date)',
            'CREATE INDEX IF NOT EXISTS booking_holds_status_expiry_idx ON booking_holds (status, expires_at)',
            'CREATE INDEX IF NOT EXISTS payment_transactions_reservation_status_idx ON payment_transactions (reservation_id, status)',
            'CREATE INDEX IF NOT EXISTS payment_refunds_payment_status_idx ON payment_refunds (payment_transaction_id, status)',
            'CREATE INDEX IF NOT EXISTS notifications_recipient_read_created_idx ON notifications (recipient_user_id, read_at, created_at DESC)',
            'CREATE INDEX IF NOT EXISTS notification_deliveries_status_schedule_idx ON notification_deliveries (status, scheduled_at)',
            'CREATE INDEX IF NOT EXISTS support_tickets_customer_created_idx ON support_tickets (customer_id, created_at DESC)',
            'CREATE INDEX IF NOT EXISTS support_tickets_status_priority_idx ON support_tickets (status, priority, created_at)',
            'CREATE INDEX IF NOT EXISTS conversation_messages_conversation_created_idx ON conversation_messages (conversation_id, created_at)',
        ];

        foreach ($indexes as $statement) {
            DB::statement($statement);
        }
    }

    public function down(): void
    {
        foreach ([
            'reservations_customer_created_idx',
            'reservations_hotel_status_checkin_idx',
            'reservation_rooms_reservation_idx',
            'room_inventory_room_date_idx',
            'booking_holds_status_expiry_idx',
            'payment_transactions_reservation_status_idx',
            'payment_refunds_payment_status_idx',
            'notifications_recipient_read_created_idx',
            'notification_deliveries_status_schedule_idx',
            'support_tickets_customer_created_idx',
            'support_tickets_status_priority_idx',
            'conversation_messages_conversation_created_idx',
        ] as $index) {
            DB::statement("DROP INDEX IF EXISTS {$index}");
        }
    }
};
