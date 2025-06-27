# Customers Table Schema (fleetforge.customers)

| Column Name            | Data Type                  | Nullable | Notes / Form Field              |
|------------------------|----------------------------|----------|---------------------------------|
| id                     | INT AUTO_INCREMENT         | NO       | Primary Key                     |
| company_name           | VARCHAR(255)               | NO       | `company_name`                  |
| contact_name           | VARCHAR(255)               | YES      | `contact_name` (was customer_name) |
| email                  | VARCHAR(255)               | YES      | `email`                         |
| phone                  | VARCHAR(50)                | YES      | `phone`                         |
| alt_phone              | VARCHAR(50)                | YES      | `alt_phone`                     |
| address                | TEXT                       | YES      | `address`                       |
| city                   | VARCHAR(100)               | YES      | `city`                          |
| state                  | VARCHAR(100)               | YES      | `state` (was province)          |
| postal_code            | VARCHAR(20)                | YES      | `postal_code`                   |
| country                | VARCHAR(100)               | YES      | `country`                       |
| website                | VARCHAR(255)               | YES      | `website`                       |
| tax_id                 | VARCHAR(100)               | YES      | `tax_id`                        |
| dot_number             | VARCHAR(100)               | YES      | `dot_number`                    |
| mc_number              | VARCHAR(100)               | YES      | `mc_number`                     |
| billing_contact_name   | VARCHAR(255)               | YES      | `billing_contact_name` (was billing_name) |
| billing_email          | VARCHAR(255)               | YES      | `billing_email`                 |
| billing_phone          | VARCHAR(50)                | YES      | `billing_phone`                 |
| billing_address        | TEXT                       | YES      | `billing_address`               |
| notes                  | TEXT                       | YES      | `notes`                         |
| status                 | ENUM('active','inactive')  | YES      | `status`                        |
| credit_limit           | DECIMAL(12,2)              | YES      | `credit_limit`                  |
| payment_terms          | VARCHAR(100)               | YES      | `payment_terms`                 |
| created_at             | DATETIME                   | YES      | default: current_timestamp()    |
| updated_at             | DATETIME                   | YES      | default: current_timestamp()    |