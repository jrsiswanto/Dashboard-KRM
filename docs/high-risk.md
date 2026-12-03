# Laporan Security High Risk

### 1. [PUBLIC_WRITE] DELETE /admin/aktivitas/{id}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /admin/aktivitas/{id}` requires no authentication — anyone can call this endpoint.

### 2. [PUBLIC_WRITE] DELETE /admin/csr/pengajuan/{id}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /admin/csr/pengajuan/{id}` requires no authentication — anyone can call this endpoint.

### 3. [PUBLIC_WRITE] DELETE /admin/csr/{id}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /admin/csr/{id}` requires no authentication — anyone can call this endpoint.

### 4. [PUBLIC_WRITE] DELETE /admin/pesan/{contact}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /admin/pesan/{contact}` requires no authentication — anyone can call this endpoint.

### 5. [PUBLIC_WRITE] DELETE /admin/program/{id}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /admin/program/{id}` requires no authentication — anyone can call this endpoint.

### 6. [PUBLIC_WRITE] DELETE /program_content/{programContent}
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Mutating `DELETE /program_content/{programContent}` requires no authentication — anyone can call this endpoint.

### 7. [MISSING_THROTTLE] POST /confirm-password
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/confirm-password` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

### 8. [MISSING_THROTTLE] POST /forgot-password
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/forgot-password` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

### 9. [MISSING_THROTTLE] POST /logout
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/logout` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

### 10. [MISSING_THROTTLE] POST /register
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/register` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

### 11. [MISSING_THROTTLE] POST /reset-password
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/reset-password` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

### 12. [MISSING_THROTTLE] PUT /password
- **Severity:** HIGH
- **Lokasi:** -:
- **Masalah:** Sensitive endpoint `/password` has no rate-limiting — add `throttle:` middleware to prevent brute-force attacks.

