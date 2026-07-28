# Database Seeding Summary

This file documents what `DatabaseSeeder` inserts into the database.

## Roles
- `admin`
- `student`

## Permissions
- `view admin dashboard`
- `manage students`
- `manage courses`
- `register courses`

## Seeded Users
- `admin@example.com` - Admin User
- `student@example.com` - Student User

## Seeded Courses
- `CS-101` - Computer Fundamentals
- `MTH-201` - Applied Mathematics

## Seeded Students
- `STD-1001` - Ali Raza
- `STD-1002` - Sara Ahmed

## Enrollment Data
- `STD-1001` is enrolled in both seeded courses.
- `STD-1002` is enrolled in `CS-101`.

## Notes
- Public registration creates only `student` accounts.
- `admin` accounts are created by the system, not by public sign-up.
- `staff` was removed and is no longer part of the app or database setup.