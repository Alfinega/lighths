# Forms and dashboard

The website stays on Vercel. This folder runs on the Namecheap hosting, next to its PostgreSQL database.

| Address | What it does |
|---|---|
| `lighths.dev.alfinega.com/api/*` | Vercel passes it to `api.alfinega.com/lighths/api/*` |
| `lighths.dev.alfinega.com/admin` | Vercel passes it to `api.alfinega.com/lighths/admin.php` |

- Code on the hosting: `~/lighths-site` (a Git copy of this repo). `~/api.alfinega.com/lighths` links to `server/public`.
- Settings and passwords: `~/lighths-private/config.php`. Outside the website and outside Git.
- Database: `alfiicyt_lighths`.

## Set up (once, in cPanel > Terminal)
Terminal is hidden until SSH is on: cPanel > Exclusive for Namecheap Customers > Manage Shell. Then it is under Advanced.

    bash ~/lighths-site/server/bin/setup.sh
Later: `setup.sh login` for a new dashboard login or password, `setup.sh whatsapp` to connect WhatsApp.

## Update after a change in Git
    cd ~/lighths-site && git pull && bash server/bin/setup.sh migrate

## WhatsApp templates
Create both in Meta's WhatsApp Manager. Category: Utility. Language: English (`en`). They must be approved before messages go out.

**lhs_application_received** (to the parent)
> Hello {{1}}, Light High School Seguku has received the application for {{2}} ({{3}}). Your reference number is {{4}}. Our admissions team will contact you about the next steps.

**lhs_new_application** (to the school)
> New application: {{1}} ({{2}}). Parent: {{3}}, phone {{4}}. Reference {{5}}. Open the dashboard to see the full details.
