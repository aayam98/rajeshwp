=== Theatre Compliance Staff Portal ===
Version: 2.6.4
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
License: GPL-2.0-or-later

Private, login-protected staff portal with two tools: the Theatre Compliance site assessment estimator and the Theatre Compliance job report.

== What it does ==

* Adds a private page at https://yoursite/estimator/ with its own staff sign-in.
  Staff only ever see the estimator – never the WordPress dashboard or admin bar.
* Two staff roles:
  - Theatre Compliance Estimator – fills in assessments and job reports, and sees only their own jobs.
    Estimators do not see applications, onboarding or quotation requests.
  - Theatre Compliance Office   – sees every job, can add pricing, and has "View / Save PDF" on each job.
    Office staff also see applications, onboarding and quotation requests.
  Administrators have the Office permissions as well.
* Work saves on the device as staff type (works offline at venues), then syncs to
  this website's own database when online. Staff can continue a job on another device.
* Photos are shrunk on the device (about 300 KB each), then stored in
  wp-content/uploads/ttc-estimator-private/ – only served to signed-in staff.
* Print / Save as PDF on iPad, iPhone, Mac and Windows. "Download file" saves a copy
  of a job that opens in any browser and can be imported back.
* Dashboard › Estimator Jobs lists every job with "Open in estimator" and
  "View / Save PDF". Deleted jobs go to the trash and can be restored.
* If the same job is changed on two devices at once, both versions are kept
  (the second appears as a "conflict copy") – nothing is overwritten.

== Job reports (new in 2.0) ==

* Address: https://yoursite/estimator/reports/ . Staff switch between "Estimator" and
  "Job reports" from the menu at the top of the portal.
* Same saving as the estimator: on the device first, then synced here. Reports get their
  own numbers (#0001, #0002 ...), separate from estimator jobs.
* Preview shows the report as the client will read it.
* Download PDF: the website builds the PDF (bundled Dompdf library, in lib/). Every photo
  in the PDF links to its full-size copy, which opens in the browser without signing in.
  Links are signed so they cannot be guessed, and stop working if the report is deleted.
* Send: emails the PDF as an attachment, with editable To, CC, subject and message,
  Reply-To set to the staff member, and an optional copy to them. Each send is logged.
* Duplicate starts a new report from an old one (keeps written sections, clears client
  details and photos). Old .json drafts from the earlier Report Studio can be imported.
* Dashboard › Job Reports lists every report with View PDF and the last time it was sent.
* Company details on the report can be changed with the ttc_report_company filter.

== Quotation requests (office and admins only) ==

* Public form: https://yoursite/request-a-quotation/ . Anyone can request a quote, no login.
* Submissions appear in the portal under Quotation Requests. Estimators do not see this tab,
  the page, or the data.

== Job applications and onboarding (new in 2.1, office and admins only) ==

* Public Employment Application: https://yoursite/job-application/ . Anyone can apply,
  no login. Link to it from a Careers page or button. Spam protection: a hidden field,
  a minimum time on the page, and a limit per connection.
* Applications appear in the portal under the "Applications" tab, with status
  (New, Contacted, Interview, Hired, Not suitable), office notes and a PDF.
  "Send onboarding link" turns an applicant into a new employee.
* Employee Onboarding: office staff create a private link per approved employee under the
  "Onboarding" tab (optionally emailed straight away). The link works once and expires
  after 3, 7, 14 or 30 days; it can be extended, emailed again or cancelled.
  Address: https://yoursite/employee-onboarding/?t=... (only valid with a link).
* Tax File Number, BSB, account number and account name are stored encrypted with the
  site's security keys and only shown to office staff and admins. The PDF hides most of
  the TFN. Uploaded documents and signatures are kept in the private uploads folder.
  If you ever change the keys in wp-config.php, first add
      define( 'TTC_HR_KEY', 'a long random phrase' );
  (before any onboarding forms are submitted, and never change it afterwards), otherwise
  stored TFN and bank details can no longer be read.
* Estimators never see the Applications or Onboarding tabs, pages or data.
* New submissions are emailed (without personal details) to the address set under
  Estimator Jobs > Setup & help, or the site admin email.
* Public addresses can be changed with the ttc_hr_public_slugs filter.

== Email ==

Reports are sent with WordPress's normal email (wp_mail). Many hosts deliver this poorly;
install an SMTP plugin (for example WP Mail SMTP) and send a test report to yourself
before staff start using it.

== Installing ==

1. Plugins › Add New › Upload Plugin › choose ttc-estimator-portal.zip › Install › Activate.
2. Settings › Permalinks › click "Save Changes" once (refreshes the /estimator/ address).
3. Estimator Jobs › Setup & help – check that all items show a green tick.
4. Users › Add New for each staff member, role "Theatre Compliance Estimator" or "Theatre Compliance Office",
   with "Send the new user an email" ticked so they set their own password.
5. Send staff the link: https://yoursite/estimator/

== Hosting notes ==

* HTTPS: the estimator always switches to https:// when the site address uses https.
* Page caching (LiteSpeed Cache, WP Rocket, W3TC, Cloudflare APO, host caching):
  the page sends "do not cache" headers, but also add /estimator/ to the plugin's
  "never cache" list to be safe.
* Security plugins: the estimator syncs through the WordPress REST API
  (/wp-json/ttc/v1/…) for signed-in users. If a plugin blocks the REST API, allow
  the "ttc" namespace.
* Nginx servers do not read .htaccess. Add this to the site config:
      location ^~ /wp-content/uploads/ttc-estimator-private/ { deny all; }
* Photo uploads: each photo is normally well under 1 MB. If a photo fails to sync,
  check PHP post_max_size / upload limits (8 MB or more is plenty).
* Backups: jobs are in the normal WordPress database and photos in wp-content/uploads,
  so a normal site backup includes them.
* The address can be changed by adding define( 'TTC_EST_SLUG', 'your-slug' ); to
  wp-config.php, then re-saving Settings › Permalinks.

== Notes for staff ==

* Sign-in stays active on the device ("Keep me signed in"). Forgotten passwords:
  use "Forgot your password?" on the sign-in page.
* Data is kept on each device too. Safari can clear website data that has not been
  used for several weeks – jobs that have synced are safe on the website regardless.
* Deactivating or deleting the plugin does not delete any jobs or photos.
