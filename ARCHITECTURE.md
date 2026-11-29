# Architecture

## Stack selection

- **PHP 8.1 + PDO:** works with WAMP and supports password hashing, cryptographically secure random code generation and transactions.
- **MySQL/MariaDB with InnoDB:** relational integrity, unique constraints, row-level locking and durable ledger entries.
- **HTML/CSS/vanilla JavaScript:** a responsive customer and factory-owner interface without a build step.
- **SHA-256 code hashes:** the database can verify a submitted code without storing its plaintext equivalent.

## High-level system diagram

```mermaid
flowchart TD
  F[Factory owner] --> A[Admin dashboard]
  A --> B[Generate code batch]
  B --> H[Hash each one-time code]
  H --> DB[(Database: code hashes and batch rules)]
  B --> CSV[One-time CSV for packaging]
  CSV --> BOX[Scratch-off code inside sealed product box]
  C[Customer] --> REG[Register / log in]
  BOX --> C
  C --> CLAIM[Enter product code]
  CLAIM --> CHECK{Valid, unused and within rate limit?}
  CHECK -->|No| DENY[Reject claim]
  CHECK -->|Yes| LEDGER[Add points ledger entry]
  LEDGER --> DB
  C --> SHOP[Browse and redeem rewards]
  SHOP --> DB
  A --> MON[Monitor customers, claims and redemptions]
  MON --> DB
```

## Data model

```mermaid
erDiagram
  CUSTOMERS ||--o{ POINTS_LEDGER : owns
  CUSTOMERS ||--o{ PRODUCT_CODES : claims
  CODE_BATCHES ||--o{ PRODUCT_CODES : creates
  CUSTOMERS ||--o{ REWARD_REDEMPTIONS : requests
  REWARDS ||--o{ REWARD_REDEMPTIONS : selected
  CUSTOMERS {
    bigint id PK
    varchar full_name
    varchar mobile UK
    varchar email
    varchar password_hash
  }
  CODE_BATCHES {
    bigint id PK
    varchar batch_name
    int points_value
    int quantity
  }
  PRODUCT_CODES {
    bigint id PK
    bigint batch_id FK
    char code_hash UK
    enum status
    bigint redeemed_by FK
    timestamp redeemed_at
  }
  POINTS_LEDGER {
    bigint id PK
    bigint customer_id FK
    int points_delta
    enum entry_type
    bigint reference_id
  }
  REWARDS {
    bigint id PK
    varchar title
    int points_cost
    int stock
    boolean active
  }
  REWARD_REDEMPTIONS {
    bigint id PK
    bigint customer_id FK
    bigint reward_id FK
    int points_spent
    enum status
    varchar redemption_ref UK
  }
```

## Key flows

1. Owner creates a batch. Each random code is hashed with SHA-256 and only the hash is persisted. Plaintext codes are returned once for secure packaging.
2. Customer submits a code while authenticated. The server validates format and rate limit, hashes the code, then starts a transaction and locks the matching unused code row.
3. If the code is valid and unused, its status is changed to redeemed and an earning entry is inserted into the points ledger in the same transaction.
4. Customer redeems a reward. The server locks the customer and reward rows, verifies balance and stock, reduces stock, creates a redemption request and adds a negative ledger entry atomically.
5. Owner monitors dashboard metrics, code batch utilization and redemption requests. Cancellation refunds points and restores stock.

## Security controls and gaps

- Passwords use `password_hash` / `password_verify`; SQL uses prepared statements.
- Code generation uses `random_int`; only hashes are stored; unique DB index prevents duplicate hashes.
- Claim transaction + row lock prevents simultaneous double redemption of the same code.
- IP attempt throttle is a basic abuse control and can be bypassed by distributed IPs; production needs stronger risk controls.
- Customer forms use CSRF tokens. Admin forms should be extended with CSRF validation for all state-changing actions before production.
- HTTPS, OTP verification, audit logging, backup/retention policies and MFA are required for production.
