# weekly-auction-close Specification

## Purpose
How a weekly live auction (auction type 2) closes and settles: winners, invoices, the Sold Items
Archive and unsold lots. Verified on production by the week 17 test (Dec 6, 2026) and the week 14
close (Dec 20, 2026).

## Requirements

### Requirement: Late bids extend a lot's closing time
A bid placed on a lot inside the configured closing window (3 minutes in production) MUST extend that
lot's end time by the configured extension (5 minutes in production). Lots without late bids SHALL
close at their scheduled time.

#### Scenario: Bid in the last three minutes
- **WHEN** a buyer bids on a lot with 2 minutes 40 seconds left
- **THEN** the lot's end time moves 5 minutes later
- **AND** other lots in the same week keep their own end times

#### Scenario: Bid before the closing window
- **WHEN** a buyer bids on a lot with 10 minutes left
- **THEN** the lot's end time does not change

### Requirement: Lots settle as each one ends
The system SHALL settle each lot within a few minutes after its own end time, including lots whose
end time was extended. No lot SHALL remain open for bidding after its end time has passed and settlement has run.

#### Scenario: Some lots extended
- **WHEN** 31 lots end at 6:00 PM and 9 extended lots end between 6:02 PM and 6:14 PM
- **THEN** the 31 lots are settled shortly after 6:00 PM
- **AND** each extended lot is settled shortly after its own end time

### Requirement: The week finishes closed and unlocked
After its last lot settles, the auction week SHALL be marked closed and MUST NOT be left locked for
processing. A week that stays locked longer than 15 minutes MUST trigger an alert email to the admin.

#### Scenario: Normal close
- **WHEN** the last lot of the week has settled
- **THEN** the week is marked closed
- **AND** the week is not locked for processing

#### Scenario: Close gets stuck
- **WHEN** a week has been locked for processing for more than 15 minutes
- **THEN** the admin receives a stuck-lock alert email

### Requirement: Exactly one winning bid per sold lot
A lot that received at least one bid SHALL be marked sold, and exactly one of its bids MUST be marked
as the winning bid. The winner and amount MUST match the highest bidder and current price the site
showed for that lot just before it closed.

#### Scenario: Several bidders
- **WHEN** a lot closes with 37 bids from three buyers and buyer B shown as highest at $191
- **THEN** the lot is marked sold to buyer B at $191
- **AND** exactly one bid on the lot is marked as won, buyer B's $191 bid

### Requirement: Maximum bids win at one increment above the competition
When a buyer has set a maximum bid, the system SHALL bid for them automatically up to that maximum.
The winning price MUST be one increment above the next-highest competing bid, not the full maximum,
unless the competition reaches the maximum.

#### Scenario: Maximum bid against direct bids
- **WHEN** buyer A sets a $50 maximum and buyers B and C keep bidding the minimum below it
- **THEN** buyer A stays the highest bidder
- **AND** the lot sells to buyer A at one increment above the last competing bid ($36 in the test)

#### Scenario: Two maximum bids
- **WHEN** buyer A sets a $35 maximum and buyer B later sets a $72 maximum
- **THEN** the lot sells to buyer B at A's maximum plus one increment ($38 in the test)

### Requirement: The earlier maximum bid wins a tie
If a bid equals another buyer's existing maximum bid, the buyer whose maximum was set first SHALL
keep the lead and win at that amount.

#### Scenario: Direct bid equal to an existing maximum
- **WHEN** buyer A has a $30 maximum and buyer B then bids exactly $30
- **THEN** buyer A remains the highest bidder and wins at $30
- **AND** buyer B is told they were outbid

### Requirement: No bids are lost at the close
Every bid placed on a lot before it closed MUST be kept in the lot's closed bid history, with none
lost and none duplicated.

#### Scenario: Bid history after the close
- **WHEN** a lot showed 39 bids just before it closed
- **THEN** its closed bid history contains exactly 39 bids

### Requirement: One buyer invoice per sold lot
Each sold lot MUST be on exactly one buyer invoice, for the winning buyer and the winning amount. The
invoice SHALL be created unapproved and MUST NOT be sent to the buyer until an admin approves it.

#### Scenario: Invoice after the close
- **WHEN** a lot is sold to buyer C at $10
- **THEN** exactly one buyer invoice covers the lot, for buyer C at $10
- **AND** the invoice is unapproved and unpaid until an admin approves it

### Requirement: Sold lots appear once in the Sold Items Archive
Each sold lot MUST have exactly one Sold Items Archive entry for the week it sold in, showing the
winner and the sold amount.

#### Scenario: Archive entry after the close
- **WHEN** a lot is sold in week 14
- **THEN** the Sold Items Archive has exactly one entry for that lot in week 14

### Requirement: Lots with no bids close unsold
A lot that received no bids SHALL close unsold. It MUST NOT have a winning bid, an invoice or a Sold
Items Archive entry, and it MUST NOT be relisted as a fixed-price item.

#### Scenario: No bids
- **WHEN** a lot closes without any bids
- **THEN** it is marked unsold
- **AND** no invoice or Sold Items Archive entry exists for it
- **AND** no fixed-price copy of the item is created

### Requirement: Settlement failures are reported
If a sold lot cannot be fully settled (winning bid, invoice and Sold Items Archive entry), the system
MUST report the failure to the admin by email rather than fail silently.

#### Scenario: Invoice cannot be created
- **WHEN** settlement of a sold lot fails to create its invoice
- **THEN** the admin receives an alert naming the lot that needs attention
