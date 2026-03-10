# TODO List for Donor Program Improvements

## 1. Fix Request History in my_requests.php
- [x] Update query to fetch from `blood_donations` table instead of `blood_request`
- [x] Change table headers and data to display donor's own donation requests (age, disease, unit, status, date)

## 2. Update Donor Login Page
- [x] Add password field to login form
- [x] Change layout from long form to square card format
- [x] Update authentication logic to check password

## 3. Update Donor Signup Page
- [x] Add password field to registration form
- [x] Update database insertion to include password (hashed)

## 4. Update Donor Dashboard
- [x] Make request stats dynamic (total, pending, approved, rejected) from `blood_donations` table
- [x] Make quick action buttons functional (link to make_request.php and my_requests.php)
- [x] Ensure stats update after each request submission

## 5. Testing and Verification
- [x] Test login/signup with password
- [x] Verify request history shows donor's requests
- [x] Check dashboard stats update after making requests
- [x] Ensure quick actions are interactive
