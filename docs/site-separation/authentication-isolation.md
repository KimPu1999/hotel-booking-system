# Authentication isolation

Customer authentication uses Sanctum bearer tokens stored in customer `sessionStorage`. Administrator authentication uses the Laravel web session plus CSRF/MFA. The customer provider never calls administrator endpoints; the admin provider never uses the customer token.

Configured local origins are `localhost:3000`/`127.0.0.1:3000` and `localhost:5173`/`127.0.0.1:5173`. CORS preflights for both origins returned 204 with the matching origin and credentials enabled. CSRF cookie endpoint returned HTTP 204.

Simultaneous browser-session proof remains pending because browser automation was unavailable.
