# Room inventory

Physical rooms are the inventory source. Inventory blocks use half-open ranges `[starts_on, ends_on)` and are separate from reservation availability. Maintenance, out-of-service, and housekeeping states must not be converted into fake real-time availability.

