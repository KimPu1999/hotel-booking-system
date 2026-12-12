# Demo data report

Added `luxora:seed-demo --force-local`. It is restricted to `local`/`testing` environments and requires explicit `--force-local`; normal `db:seed` does not call it. It is idempotent and does not delete business data.

The seed creates synthetic clearly-labelled demo organizations, hotels, destinations, amenities, room categories, room types, buildings, floors, physical rooms, rate plans, 120-day inventory, customers and coherent reservation fixtures with contacts, price snapshots, status history and reserved inventory.

The command was executed twice; stable counts remained unchanged on the second run.
