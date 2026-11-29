# Assumptions and design decisions

The brief does not specify the commercial rules, so the following explicit choices are used in this classroom implementation.

1. **Proof of purchase:** Each eligible product box contains a unique 12-character scratch-off code printed inside sealed packaging. A customer must log in and enter the code. The factory generates batches before packaging.
2. **Code value:** The factory owner chooses the points awarded per code when generating each batch. This allows different products or campaigns to award different points.
3. **Code uniqueness:** Codes use a restricted uppercase alphabet that avoids visually confusing characters (I, O, 0, 1). They are generated with PHP `random_int`.
4. **Code storage:** Only SHA-256 hashes are stored; plaintext codes are displayed once at batch creation and downloaded as CSV for the packaging process. The factory must protect the CSV.
5. **One-time use:** A code can be claimed once globally, not once per customer. Database uniqueness, row locking and status checks prevent reuse.
6. **Returning customer identity:** A normalized mobile number is the unique customer account identifier. It is not OTP-verified in this demo; customers authenticate with a password.
7. **Fraud throttling:** Code attempts are limited to 10 per IP address per hour. This is a basic control, not a full production anti-fraud service.
8. **Reward catalogue:** Rewards have a points cost, active/inactive state and stock quantity. The owner maintains these values.
9. **Redemption workflow:** A customer request deducts points and stock immediately, then appears as `requested` for the owner. Owner may approve or fulfil it. Cancellation refunds points and restores stock.
10. **Points accounting:** All earned, redeemed, refunded and adjusted points are ledger entries. Balance is calculated from the ledger, rather than maintained in a separate editable field.
11. **Concurrency:** InnoDB transactions and `SELECT ... FOR UPDATE` lock the code/customer/reward rows during claims and redemptions.
12. **Code expiry:** No expiry was specified, so codes do not expire automatically. The owner can disable codes only with a future admin extension.
13. **Customer support:** No forgot-password or mobile OTP flow is included; it is outside the classroom scope.
14. **Deployment:** No hosting provider or credentials were supplied, so no live URL is claimed.
15. **Packaging operation:** Codes should be placed inside the box under a scratch-off sticker or tamper-evident seal. Codes printed externally are easier to copy before purchase.


16. **Local admin setup:** The factory-owner admin password hash is configured through a local environment variable. Credentials are kept outside the public repository. Before deployment, configure a strong unique password and protect the environment configuration.
17. **Local database defaults:** The project defaults to MariaDB port `3307`, database `perknest`, user `root`, and an empty password to match the WAMP setup used during development. Change these values if the local WAMP installation differs.
