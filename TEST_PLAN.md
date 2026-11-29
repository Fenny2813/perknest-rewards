# Manual test plan and results

Run these tests locally and replace "Not run" with the actual result and date. Never mark a test passed unless it has been executed.

| # | Test | Expected result | Result |
|---|---|---|---|
| 1 | Register a customer | Account created; duplicate mobile rejected | Not run |
| 2 | Log in with correct password | Customer dashboard opens | Not run |
| 3 | Log in with wrong password | Login rejected | Not run |
| 4 | Owner generates a batch of 5 codes worth 10 points | 5 unique codes displayed once and downloadable as CSV | Not run |
| 5 | Claim a valid unused code | Code becomes redeemed; customer earns 10 points | Not run |
| 6 | Claim the same code again | Rejected; no extra points | Not run |
| 7 | Claim a random/non-existent code | Rejected | Not run |
| 8 | Exceed 10 attempts in one hour from same IP | Further attempts throttled | Not run |
| 9 | Claim another code from another account after it was used | Rejected globally | Not run |
| 10 | Redeem with insufficient points | Rejected; no stock or balance change | Not run |
| 11 | Redeem with enough points and available stock | Request created; points deducted; stock reduced | Not run |
| 12 | Redeem when stock is zero | Rejected | Not run |
| 13 | Owner cancels a requested redemption | Points refunded and stock restored | Not run |
| 14 | Owner approves/fulfils a redemption | Status updated | Not run |
| 15 | Two sessions claim the same code close together | Only one succeeds | Not run |

## Demo evidence to capture

- Owner code batch creation and one-time CSV download.
- Customer registration and dashboard.
- Successful claim and updated points balance.
- Duplicate-code rejection.
- Owner dashboard showing used/unused code counts.
- Reward request and owner cancellation/fulfilment.


## Additional regression checks from the first local setup

| Check | Expected result | Status |
|---|---|---|
| Open factory owner login with local demo password `Owner@123` | Login succeeds when DB is available | Not run on user's WAMP yet |
| Change ADMIN_PASSWORD_HASH environment variable | Environment value overrides local fallback | Not run |
| Claim same code from a second customer | Second claim is rejected; no extra points | Not run |
| Two simultaneous claims for one code | Only one transaction awards points | Not run |
| Cancel a reward request | Points are refunded once and stock is restored once | Not run |

Static PHP syntax check was run on the project PHP files in the build environment. Database-backed browser tests still need to be performed on the user's WAMP installation and their actual results should be recorded before submission.
