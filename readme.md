# Example curl requests

---

# Donors

## Get All Donors

```bash
curl -X GET http://localhost/api/donors \
  -H "Accept: application/json"
```

---

## Get Donor by ID

```bash
curl -X GET http://localhost/api/donors/1 \
  -H "Accept: application/json"
```

---

## Create Donor

```bash
curl -X POST http://localhost/api/donors \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Jane Doe",
    "email": "jane@example.com",
    "phone": "1234567890"
  }'
```

---

## Update Donor

```bash
curl -X PATCH http://localhost/api/donors/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Jane Updated"
  }'
```

---

## Delete Donor

```bash
curl -X DELETE http://localhost/api/donors/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

# Campaigns

## Get All Campaigns

```bash
curl -X GET http://localhost/api/campaigns \
  -H "Accept: application/json"
```

---

## Get Campaign by ID

```bash
curl -X GET http://localhost/api/campaigns/1 \
  -H "Accept: application/json"
```

---

## Create Campaign

```bash
curl -X POST http://localhost/api/campaigns \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "name": "Holiday Fund",
    "goal_amount": 500000,
    "starts_at": "2026-03-01",
    "ends_at": "2026-04-01"
  }'
```

---

## Update Campaign

```bash
curl -X PATCH http://localhost/api/campaigns/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "goal_amount": 750000
  }'
```

---

## Delete Campaign

```bash
curl -X DELETE http://localhost/api/campaigns/1 \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

# Donations

## Create Donation

```bash
curl -X POST http://localhost/api/donations \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "donor_id": 1,
    "campaign_id": 1,
    "amount": 5000,
    "method": "CARD"
  }'
```

(Amount is in cents → 5000 = $50.00)

---

# Reporting

## Top 5 Donors (Last 30 Days)

```bash
curl -X GET http://localhost/api/donors-top \
  -H "Accept: application/json"
```

---

## Total Donated by Campaign

```bash
curl -X GET http://localhost/api/total-by-campaign \
  -H "Accept: application/json"
```

---
