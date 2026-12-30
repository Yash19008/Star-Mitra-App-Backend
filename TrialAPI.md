# API Documentation: Other Calculators, User Trial & Profile Updates

---

## 1. Authentication & Common Headers

All authenticated endpoints require the **ApiKey** and standard **Bearer Token** headers:

```http
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Authorization: Bearer <AUTH_TOKEN>
Accept: application/json
Content-Type: application/json
```

---

## 2. Other Calculators API (`is_paid` Support)

### 2.1 Category-Wise Other Calculators
Retrieves active calculators within a specific category with `is_paid` status and PNG icon. Supports filtering by access level (`free` or `paid`).

- **Method:** `GET`
- **Endpoint:** `/api/other-calculators-categorywise/{id}`
- **Route Parameters:**
  - `id` *(integer, required)*: Other Calculator Category ID.
- **Query Parameters:**
  - `is_paid` *(optional, string)*: Filter by `free` or `paid`.

#### Sample Request:
```http
GET /api/other-calculators-categorywise/1?is_paid=free HTTP/1.1
Host: your-domain.com
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Authorization: Bearer <AUTH_TOKEN>
Accept: application/json
```

#### Entire Response (`200 OK`):
```json
[
  {
    "id": 5,
    "other_calculator_category_id": 1,
    "category_name": "Financial Planning",
    "icon": "https://your-domain.com/storage/uploads/other_calculators/1730460000_icon_edu.png",
    "remarks": "Child Higher Education Planner",
    "link": "https://your-domain.com/calculators/child-education",
    "is_paid": "free",
    "is_active": "yes",
    "is_new": true,
    "created_by": 1,
    "created_at": "2026-10-29T12:00:00.000000Z"
  },
  {
    "id": 6,
    "other_calculator_category_id": 1,
    "category_name": "Financial Planning",
    "icon": "https://your-domain.com/storage/uploads/other_calculators/1730460000_icon_ret.png",
    "remarks": "Retirement Corpus Sheet",
    "link": "https://your-domain.com/calculators/retirement-corpus",
    "is_paid": "paid",
    "is_active": "yes",
    "is_new": false,
    "created_by": 1,
    "created_at": "2026-10-29T12:30:00.000000Z"
  }
]
```

---

### 2.2 General Other Calculators Search & Filter
Search all calculators across categories with keyword and `is_paid` filtering.

- **Method:** `GET`
- **Endpoint:** `/api/other-calculators`
- **Query Parameters:**
  - `category_id` *(optional, integer)*: Filter by specific category ID.
  - `is_paid` *(optional, string)*: `free` or `paid`.
  - `search` *(optional, string)*: Search keyword matching remarks, link, or category name.

#### Sample Request:
```http
GET /api/other-calculators?is_paid=paid&search=retirement HTTP/1.1
Host: your-domain.com
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Authorization: Bearer <AUTH_TOKEN>
Accept: application/json
```

#### Entire Response (`200 OK`):
```json
[
  {
    "id": 6,
    "other_calculator_category_id": 1,
    "category_name": "Financial Planning",
    "icon": "https://your-domain.com/storage/uploads/other_calculators/1730460000_icon_ret.png",
    "remarks": "Retirement Corpus Sheet",
    "link": "https://your-domain.com/calculators/retirement-corpus",
    "is_paid": "paid",
    "is_active": "yes",
    "is_new": false,
    "created_by": 1,
    "created_at": "2026-10-29T12:30:00.000000Z"
  }
]
```

---

## 3. User Trial Activation API

Activates a **one-time 30-day server-side trial** for the authenticated mobile user.
- Strictly validated on the database level: Each user can activate only once.
- Implements atomic concurrency locking for high concurrency (safe for 50k+ active users).

- **Method:** `POST`
- **Endpoint:** `/api/activate-trial`
- **Authentication:** Required (`auth:sanctum`)

#### Sample Request:
```http
POST /api/activate-trial HTTP/1.1
Host: your-domain.com
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Authorization: Bearer <AUTH_TOKEN>
Accept: application/json
Content-Length: 0
```

#### Entire Success Response (`200 OK`):
```json
{
  "status": "success",
  "code": "1",
  "message": "Trial activated successfully for 30 days.",
  "trial_activated_at": "2026-11-04 23:40:00",
  "trial_expires_at": "2026-12-04 23:40:00",
  "is_trial_active": true,
  "user": {
    "id": 42,
    "full_name": "Rajesh Sharma",
    "email_id": "rajesh@example.com",
    "firebase_id": "fcm_token_sample_12345",
    "mobile_number": 9876543210,
    "date_of_birth": "1992-05-15",
    "address": "402, Lotus Residency, Ring Road",
    "city": "Surat",
    "state": "Gujarat",
    "pincode": "395007",
    "user_level": 1,
    "bio": "Certified Financial Advisor",
    "achievements": "MDRT 2025 Qualifier",
    "photo": "https://your-domain.com/storage/uploads/users/profile_42.jpg",
    "company_logo": "https://your-domain.com/storage/uploads/users/logo_42.png",
    "company_name": "Star Wealth Financials",
    "session": "auth_plain_token_hash",
    "gender": "male",
    "short_description": "Helping families secure their financial future",
    "facebook": "https://facebook.com/rajesh.finance",
    "whatsapp": "9876543210",
    "twitter": null,
    "linkedin": null,
    "instagram": "https://instagram.com/rajesh.finance",
    "app_version": "2.4.0",
    "trial_activated_at": "2026-11-04T23:40:00.000000Z",
    "trial_expires_at": "2026-12-04T23:40:00.000000Z",
    "is_active": "yes",
    "last_login": "2026-11-04 23:30:00",
    "created_by": null,
    "updated_by": null,
    "created_at": "2026-05-10T08:15:00.000000Z",
    "updated_at": "2026-11-04T23:40:00.000000Z",
    "deleted_by": null,
    "deleted_at": null,
    "is_trial_active": true
  }
}
```

#### Entire Already Activated / Error Response (`400 Bad Request`):
```json
{
  "status": "error",
  "code": "0",
  "message": "Trial has already been activated for this account.",
  "trial_activated_at": "2026-11-04 23:40:00",
  "trial_expires_at": "2026-12-04 23:40:00",
  "is_trial_active": true,
  "user": {
    "id": 42,
    "full_name": "Rajesh Sharma",
    "email_id": "rajesh@example.com",
    "mobile_number": 9876543210,
    "trial_activated_at": "2026-11-04T23:40:00.000000Z",
    "trial_expires_at": "2026-12-04T23:40:00.000000Z",
    "is_trial_active": true
  }
}
```

---

## 4. User Profile API (`GET /api/profile-show/{id}` or `GET /api/user`)

Returns full user profile along with trial plan fields and active flags so the app doesn't need to store trial status in local storage.

- **Method:** `GET`
- **Endpoint:** `/api/profile-show/{id}` or `/api/user`
- **Authentication:** Required (`auth:sanctum`)

#### Sample Request:
```http
GET /api/profile-show/42 HTTP/1.1
Host: your-domain.com
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Authorization: Bearer <AUTH_TOKEN>
Accept: application/json
```

#### Entire Response (`200 OK`):
```json
{
  "id": 42,
  "full_name": "Rajesh Sharma",
  "company_name": "Star Wealth Financials",
  "email_id": "rajesh@example.com",
  "firebase_id": "fcm_token_sample_12345",
  "mobile_number": 9876543210,
  "date_of_birth": "1992-05-15",
  "address": "402, Lotus Residency, Ring Road",
  "city": "Surat",
  "state": "Gujarat",
  "pincode": "395007",
  "user_level": 1,
  "bio": "Certified Financial Advisor",
  "achievements": "MDRT 2025 Qualifier",
  "facebook": "https://facebook.com/rajesh.finance",
  "instagram": "https://instagram.com/rajesh.finance",
  "whatsapp": "9876543210",
  "twitter": null,
  "linkedin": null,
  "company_logo": "https://your-domain.com/storage/uploads/users/logo_42.png",
  "photo": "https://your-domain.com/storage/uploads/users/profile_42.jpg",
  "is_active": "yes",
  "is_download_new": false,
  "is_servicing_new": false,
  "is_sales_new": true,
  "is_marketing_new": true,
  "is_other_calculators_new": false,
  "trial_activated_at": "2026-11-04 23:40:00",
  "trial_expires_at": "2026-12-04 23:40:00",
  "is_trial_active": true,
  "created_by": null,
  "created_at": "2026-05-10T08:15:00.000000Z"
}
```

> [!NOTE]
> If the user has never activated a trial:
> - `"trial_activated_at": null`
> - `"trial_expires_at": null`
> - `"is_trial_active": false`

---

## 5. Mobile Login API (`POST /api/login`)

When the user logs in, the returned `user` object automatically contains `trial_activated_at`, `trial_expires_at`, and `is_trial_active`.

- **Method:** `POST`
- **Endpoint:** `/api/login`

#### Sample Request:
```http
POST /api/login HTTP/1.1
Host: your-domain.com
ApiKey: XI0MGx7B48Zz3Dyb9M5qjFpVPNzC3eCPSECcLfWlyz1FF42P7R1DzFMvhyluoHy1
Content-Type: application/json
Accept: application/json

{
  "mobile_number": 9876543210,
  "firebase_id": "fcm_token_sample_12345",
  "platform": "android",
  "device_name": "Samsung Galaxy S24"
}
```

#### Entire Response (`200 OK`):
```json
{
  "code": "1",
  "is_registered": "true",
  "msg": "OTP sent successfully.",
  "user": {
    "id": 42,
    "full_name": "Rajesh Sharma",
    "email_id": "rajesh@example.com",
    "firebase_id": "fcm_token_sample_12345",
    "mobile_number": 9876543210,
    "date_of_birth": "1992-05-15",
    "address": "402, Lotus Residency, Ring Road",
    "city": "Surat",
    "state": "Gujarat",
    "pincode": "395007",
    "user_level": 1,
    "bio": "Certified Financial Advisor",
    "achievements": "MDRT 2025 Qualifier",
    "photo": "profile_42.jpg",
    "company_logo": "logo_42.png",
    "company_name": "Star Wealth Financials",
    "session": "y7kLm90...auth_token",
    "gender": "male",
    "short_description": "Helping families secure their financial future",
    "facebook": "https://facebook.com/rajesh.finance",
    "whatsapp": "9876543210",
    "twitter": null,
    "linkedin": null,
    "instagram": "https://instagram.com/rajesh.finance",
    "app_version": "2.4.0",
    "trial_activated_at": "2026-11-04T23:40:00.000000Z",
    "trial_expires_at": "2026-12-04T23:40:00.000000Z",
    "is_active": "yes",
    "last_login": "2026-11-04 23:30:00",
    "created_by": null,
    "updated_by": null,
    "created_at": "2026-05-10T08:15:00.000000Z",
    "updated_at": "2026-11-04T23:40:00.000000Z",
    "deleted_by": null,
    "deleted_at": null,
    "token": "y7kLm90...auth_token",
    "is_trial_active": true
  }
}
```

---

## 6. Check Session API (`GET /api/check-session`)

Validates whether the user's login session is active or logged in from another device. Also returns current `user` with trial status.

- **Method:** `GET`
- **Endpoint:** `/api/check-session`
- **Authentication:** Required (`auth:sanctum`)

#### Entire Response (`200 OK`):
```json
{
  "status": "success",
  "message": "Device session is valid.",
  "data": {
    "is_active": true,
    "user": {
      "id": 42,
      "full_name": "Rajesh Sharma",
      "mobile_number": 9876543210,
      "trial_activated_at": "2026-11-04T23:40:00.000000Z",
      "trial_expires_at": "2026-12-04T23:40:00.000000Z",
      "is_trial_active": true
    }
  }
}
```

---

## 7. Quick Reference Table

| Capability | Method | Endpoint | Query / Body Params | Key Response Fields |
| :--- | :--- | :--- | :--- | :--- |
| **Categorywise Calculators** | `GET` | `/api/other-calculators-categorywise/{id}` | `?is_paid=free\|paid` | `id`, `link`, `icon`, `is_paid`, `is_new` |
| **Search Calculators** | `GET` | `/api/other-calculators` | `?is_paid=free\|paid&search=...&category_id=...` | `id`, `link`, `icon`, `is_paid`, `is_new` |
| **Activate Trial (One-Time)** | `POST` | `/api/activate-trial` | None (Bearer token) | `code`, `is_trial_active`, `trial_expires_at`, `user` |
| **Current User / Profile** | `GET` | `/api/profile-show/{id}` or `/api/user` | None | Full profile + `trial_activated_at`, `trial_expires_at`, `is_trial_active` |
| **Mobile Login** | `POST` | `/api/login` | `mobile_number`, `firebase_id` | `code`, `msg`, `user` (with `is_trial_active`, `token`) |
| **Session Check** | `GET` | `/api/check-session` | None (Bearer token) | `is_active`, `user` (with trial details) |