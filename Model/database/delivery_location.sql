USE student_marketplace_test;
ALTER TABLE sm_orders ADD COLUMN IF NOT EXISTS delivery_location VARCHAR(255) NULL;
