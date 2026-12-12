# Customer website report

Customer app runs independently on port 3000, has customer token authentication, registration password length 8–12, public discovery, date/guest search and live availability result rendering. Search now calls `/api/v1/availability/search` and returns seeded published room options.

Build, typecheck and unit test pass. Full checkout, voucher, payment and account-page workflows remain incomplete.
