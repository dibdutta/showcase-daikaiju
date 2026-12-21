# keyword-search Specification

## Purpose
How buyers find items by keyword: the site-wide search box and the search within the fixed-price
(Shop Now) listing. Both searches must agree on which fixed-price items are for sale. Behaviour
confirmed against production data in December 2026, including the "marmit" mismatch fix.

## Requirements

### Requirement: A keyword is required
Both searches MUST require a keyword. An empty keyword, or the search box's placeholder text, SHALL
return the buyer to the listing page with the message "Please enter a keyword!".

#### Scenario: Empty search
- **WHEN** a buyer submits the search box without typing anything
- **THEN** the buyer is returned to the listing page
- **AND** the message "Please enter a keyword!" is shown

### Requirement: Keywords match title, description or genre
An item SHALL match when its title or description contains the keyword, ignoring case. When the
keyword matches the name of a genre, items in that genre SHALL also match.

#### Scenario: Keyword in the description only
- **WHEN** a buyer searches "marmit" and an item's description mentions Marmit but its title does not
- **THEN** that item is in the results

#### Scenario: Keyword matching a genre name
- **WHEN** a buyer searches a word that is the name of a genre
- **THEN** items in that genre are in the results, even if the word is not in their title or description

### Requirement: Fixed-price items for sale are searchable
A fixed-price item SHALL appear in search results only when it is approved, has a main picture and is
for sale: either never sold, or reopened and relisted after a sale. Sold fixed-price items MUST NOT appear.

#### Scenario: Relisted item
- **WHEN** a fixed-price item was sold, then reopened and relisted, and a buyer searches a word in its title
- **THEN** the item appears in the results of both searches

#### Scenario: Sold item
- **WHEN** a fixed-price item has been sold and not relisted
- **THEN** it does not appear in either search

### Requirement: Both searches agree on fixed-price items
For the same keyword, the site-wide search and the fixed-price listing search MUST return the same
set of fixed-price items.

#### Scenario: Same keyword in both searches
- **WHEN** a buyer searches "marmit" in the site-wide search and in the fixed-price listing search
- **THEN** both return the same 5 fixed-price items

### Requirement: Items in a cart are hidden from site-wide search
A fixed-price item that is in a buyer's cart MUST NOT appear in site-wide search results.

#### Scenario: Item in a cart
- **WHEN** a buyer has a fixed-price item in their cart and another buyer searches a word in its title
- **THEN** the item does not appear in the site-wide results

### Requirement: Site-wide search includes open auction lots only
Besides fixed-price items, the site-wide search SHALL include auction lots that are approved, have a
main picture and are open for bidding now. Lots whose auction has not started or has ended MUST NOT
appear in it.

#### Scenario: Lot open for bidding
- **WHEN** a weekly auction is running and a buyer searches a word in one of its lot titles
- **THEN** that lot appears in the site-wide results

#### Scenario: Lot whose auction has ended
- **WHEN** a lot's auction has ended and a buyer searches a word in its title
- **THEN** the lot does not appear in the site-wide results

### Requirement: No matches shows an empty result, not an error
A search with no matching items MUST show an empty result list. It MUST NOT show an error page,
including on the Extended Auction listing after all extended lots have closed.

#### Scenario: Search on the Extended listing after the close
- **WHEN** a buyer searches the Extended Auction listing after every extended lot has closed
- **THEN** the page loads with no results and no error
