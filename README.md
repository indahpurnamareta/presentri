# Presentri — Teacher Attendance & Permission Management System

Presentri is a mobile-based attendance and permission management application designed for teachers and educational staff. The system uses QR Code scanning and geolocation validation to support attendance recording and monitoring.

## Key Features

- QR Code-based attendance recording
- Geolocation validation for attendance
- Attendance records for check-in and check-out
- Permission submissions for sick leave, personal leave, official duties, and work from home
- Real-time attendance monitoring and reporting
- Role-based access for teachers, school principals, and curriculum administrators
- Push notifications using Firebase Cloud Messaging (FCM)
- Device Binding

## Application Screenshots

### Web Admin Dashboard
![Presentri Web Admin Dashboard](docs/screenshots/dashboard-admin.png)

### Mobile Dashboard — GTK
![Presentri Mobile Dashboard](docs/screenshots/dashboard-gtk.png)

### QR Code Attendance
![QR Code Attendance](docs/screenshots/presensi-qr.png)

### GTK Permission Request
![GTK Permission Request](docs/screenshots/pengajuan-izin.png)

### Principal Approval
![Principal Approval](docs/screenshots/approval-kepala-sekolah.png)

### Attendance Monitoring and Reports
![Attendance Monitoring and Reports](docs/screenshots/rekap-presensi.png)


## Tech Stack

**Backend:** Laravel, PHP, MySQL, REST API  
**Mobile:** Flutter, Dart  
**Integrations:** QR Code, Geolocation, Firebase Cloud Messaging

## Project Structure

- `backend/` — Laravel web application and REST API
- `mobile/` — Flutter mobile application

## My Contribution

Developed the application as a final-year project, covering requirements analysis, system design, implementation, and testing.

## Testing
### Testing Overview
Conducted manual functional testing using TestRail to manage test cases, execute test scenarios, and document testing results across Presentri's web and mobile applications.
![Testing Overview](docs/screenshots/overview_testrail.png)

### Test Case Design
Designed and documented 80+ test cases covering various scenarios to validate the functionality of Presentri's web and mobile applications.
![Test Case Design](docs/screenshots/testcase.png)

### Test Execution
Executed test cases using TestRail, recorded actual results, and evaluated application behavior against expected results to identify functional issues.
![Test Execution](docs/screenshots/testrun.png)
![Test Execution](docs/screenshots/testrun2.png)
![Test Execution](docs/screenshots/execution.png)

### Bug Reporting
Documented and reported identified defects using Jira, including reproduction steps, expected results, and actual results.
![Bug Reporting](docs/screenshots/bug1.png)
![Bug Reporting](docs/screenshots/bug1-1.png)


## 🔗 Live QA Documentation
- **Google Sheets Test Portfolio:** [[Manual Test]](https://docs.google.com/spreadsheets/d/1aVC6Dqrq1EivC3RnAOt8mX12QLYsQT9Xm4Y_INJkDQA/edit?usp=sharing)
- **Tester:** Indah Purnama Reta

## Project Status

Academic final-year project. The application was developed for SMAN 3 Padang and has not yet been deployed for operational use.

## Notes

Configuration files, credentials, and user-uploaded documents are excluded from this repository. Local environment setup is required to run the application.
