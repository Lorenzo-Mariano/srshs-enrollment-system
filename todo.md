Today:

Main goal - Make it so that students can open their pages lol
Main problem - the route to load said pages require fetching 
associated schedules, subjects, etc. which the 'users' table 
can't accomodate. We need to go back to the students table (woah shocker)


We will also need to allow students to log in before being
approved of their enrollment. Maybe next time pa natin 
ipapalogin through LRN.

DONE
1 - Make migration to add password column to students table (approval status is in 
    the table of student_registration)
2 - Make it so that upon enrollment submission, their account is made
    (in other words, make the record in the student table).
3 - Make it so that the students can log in, approved or not.
4 - Change the way it checks for the role on the sidebar
5 - Move the password from the approved-mail view to the enrollment_confirmed view.
6 - show them pages properly
7 - rebase onto main

Not Done
8 - Fix enrollment status not being legible
9 - When logging in as admin, make it redirect to admin dashboard.
10 - add SY to section table, then backfill them bihs

Current Problem: Logged  in as admin,but not getting through the middleware (which I think is not even finished)
