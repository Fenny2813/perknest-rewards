# AI usage log — complete with your actual interactions

This file is a record template. Keep only prompts that were actually used during your build and update the two mistake sections with real observations from your tests. Do not submit invented AI interactions.

## Key prompts / interactions (5–10 required)

1. **Requirements breakdown:** "Convert the factory's customer loyalty brief into customer, factory-owner, purchase-proof, fraud-prevention and reward-management features."
   - Review whether every brief requirement is represented.
2. **Purchase proof design:** "Compare receipt upload, QR code and unique scratch-off code inside sealed product packaging for proving purchase in a factory box loyalty program."
   - Decision used here: one-time code inside sealed packaging.
3. **Data model:** "Design tables for customers, code batches, hashed product codes, points ledger, rewards and redemptions."
   - Verify primary keys, foreign keys and unique constraints.
4. **Secure code generation:** "Generate unique 12-character codes with PHP cryptographic randomness and store only hashes."
   - Check that plaintext is not persisted in the database.
5. **AI mistake #1 — trusting a code's format only:** Record any generated version that accepted a code based only on its length/pattern without checking its database status.
   - How noticed: test an invented or already-claimed code.
   - Fix: query the stored hash and require `status='unused'` inside a transaction.
6. **AI mistake #2 — non-atomic point updates:** Record any version that inserted points or marked a code used in separate, non-transactional operations.
   - How noticed: inspect failure paths or test repeated/concurrent claims.
   - Fix: lock the code row and update code status plus points ledger in one InnoDB transaction.
7. **Redemption workflow:** "Implement reward redemption with stock checks, point balance checks, and a refund if the factory cancels."
   - Verify negative ledger entry, stock decrement and cancellation refund.
8. **Testing prompt:** "Create a manual test plan for valid claims, duplicate claims, invalid codes, rate limiting, reward redemption, stock limits and cancellation refunds."
   - Run the tests and record actual results.

## Required real mistake evidence

Before submission, replace the example mistake descriptions above with two real mistakes from your AI-assisted work. For each, write: the incorrect AI output, the test or observation that exposed it, the code change made, and the test result. Attach screenshots or commit references where possible.
