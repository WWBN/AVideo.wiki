# CertifyComplete plugin

The CertifyComplete plugin creates printable completion certificates for students who watch enough of a course. A course is a program (playlist) of videos. Students follow their progress, request the certificate, and open the printable certificate after an administrator issues it. Each certificate has a QR code and a link that anyone can use to check that it is genuine.

This is a separately distributed commercial add-on. See the [AVideo plugin marketplace](https://streamphp.com/marketplace/) or contact AVideo for package availability. A catalog entry does not necessarily mean the package is available for purchase.

**Important:** the plugin is made for Brazil. Students must enter their full name and their **CPF** (Brazilian taxpayer number, 11 digits) before they can get certificates, and paid certificates use **Pix** with prices in Brazilian reais (BRL).

## Before you start

- Create the course as a program with its videos: see [Programs, playlists and series](<Program-(Playlist)-to-series>).
- Enable the [Scheduler plugin](Scheduler-Plugin) and install its every-minute cron job. Student progress is updated by the Scheduler; without it, progress never changes.

## Enable it

1. Go to **Admin Panel → Plugins** and find **CertifyComplete**. If the row shows **Install tables**, click it first.
2. Turn on the switch.

The plugin row has these buttons:

| Button | What it is for |
| --- | --- |
| **Manage Courses** | Choose which programs give a certificate |
| **Manage Issuance** | Approve (issue) or revoke certificates |
| **Payment Settings** | Free or paid certificates, Pix details |
| **Manage Identities** | See or unlock the name and CPF students entered |
| **Customize Certificate** | Upload the background image and the signature |

## 1. Create a course

1. Click **Manage Courses**, then **Add Certificate Course**.
2. Choose the **Course/Playlist**.
3. Optional: **Alternate Course Name** (the name printed on the certificate instead of the program name) and **Extra Information**.
4. Set **Minimum Required Progress (%)**: how much of the course the student must watch.
5. Save. **Total Hours** is calculated from the duration of the course videos.

Administrators can also turn on the **Certify** switch shown on a program page.

Progress is the part of the course duration the student has watched (video and audio items only), based on the farthest point reached in each video.

## 2. Free or paid certificates

Click **Payment Settings**:

- **Fixed Certificate Value (BRL)**: `0` for free certificates, or the price of every certificate.
- For paid certificates: **Upload QR Code** (your Pix QR code image), the **Payment Code** (Pix copy-and-paste code) and **Payment Instructions** (for example, where to send the receipt).
- Click **Save Payment Settings**. The QR image and form values are saved together after image processing finishes. Saving text without selecting another QR preserves the existing image. Use **Help** for the guided tour.

With value `0`, the student sees an approval notice without payment instructions. Administrator issuance is still required.

The plugin does not confirm payments automatically. You check the payment yourself before issuing.

## 3. Issue certificates

Click **Manage Issuance**. The list shows each student, course, progress, request date and status.

- **Issue Certificate** (for eligible students): the student can download the certificate right away.
- **View PDF**: opens the printable certificate. In the browser print dialog choose **Save as PDF** to save a file.
- **Revoke**: cancel a certificate. The student must request it again.

## 4. Change the certificate design

- **Customize Certificate**: select an image under **Background** or **Signature**, adjust its crop/zoom and click **Save** in that same panel. Save the two images separately. Output sizes are 3508 by 2480 px and 1280 by 659 px; use a transparent PNG for the signature. The editor adapts to a narrow screen while retaining its output dimensions.
- **Edit parameters** on the plugin row:

| Option | Default | What it does |
| --- | --- | --- |
| `textTitle` | Certificate of Completion | Title of the certificate |
| `textCertificate` | text with placeholders | The certificate text (HTML) |
| `css` | margins in cm | Extra style for the certificate |
| `SigningAuthorityName` | example text | Line printed under the signature |
| `showCertificatesOnLeftMenu` | off | Adds **My Certificates** to the left menu |

Placeholders you can use in `textCertificate`: `{site_name}`, `{name}`, `{cpf}`, `{course_name}`, `{course_duration}` (hours), `{date_of_certificate}`, `{extra_info}`, `{progress_percent}`.

## What students do

1. Open **My Certificates**: a tab in **My Account**, or the left menu item if you turned it on.
2. The first time, fill in **Full Name** and **CPF** and click **Confirm Identity**. After that, only an administrator can unlock these details for changes (**Manage Identities → Unlock**).
3. Click **Watch Course** to watch the videos. **Progress** shows how much they watched and **Required** the minimum. It is updated every few minutes.
4. When the status is **Eligible**, click **Request Certificate**. For paid certificates, a page shows the value, the Pix QR code and the payment code.
5. When the status is **Issued**, click **Download Certificate**, choose **Save as PDF** in the browser print dialog, and use **Copy Validation URL** to share the validation link.

## Check a certificate

The QR code on the certificate and the validation link (`https://your-domain.com/cert/` followed by a code) open a page that shows the confirmed name and CPF, the course and the issuance date for a currently issued certificate. Anyone holding this link can see those details; share it deliberately. Revocation invalidates both download and public validation.

## Problems

| Problem | What to do |
| --- | --- |
| Progress never changes | Install the Scheduler cron job: see [Scheduler plugin](Scheduler-Plugin). Then wait a few minutes. |
| A course is missing for students | Add it in **Manage Courses** and check that it is enabled. |
| The student entered a wrong name or CPF | **Manage Identities → Unlock**; the student confirms again. |
| Progress went down | Progress is calculated from viewing statistics. Old statistics can be deleted by the [VideosStatistics](VideosStatistics-Plugin) clean-up, or by the student deleting their watch history. Choose a long clean-up period. |

A certificate from this plugin is a record from your organization. It is an accredited diploma only if your organization has that authority.

## Compatibility and checks

The current review covers CertifyComplete **2.7**, including the matching AVideo Cache update. Keep the Streamer and Cache current so validation reflects revocation immediately. Existing course, identity and design settings are retained.

Local validation covered student/admin permissions, identity locking, eligibility, free requests, issuance, printable HTML, public validation, revocation, template rendering and responsive image editing. A real Pix transfer and automatic bank reconciliation are outside this workflow; verify actual receipts before issuing paid certificates.
