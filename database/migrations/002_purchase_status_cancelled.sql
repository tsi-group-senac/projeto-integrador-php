-- Allow simulated trip cancellation / refund on client dashboard.
ALTER TABLE purchases
    MODIFY status ENUM('confirmed', 'cancelled') NOT NULL DEFAULT 'confirmed';
