#!/usr/bin/env python3
"""Writes canonical, social and structured data tags into every page, plus sitemap.xml and robots.txt.

Run from the repo root after editing page titles, descriptions or FAQs:
    python3 tools/build-seo.py
When the school's own domain is ready, change BASE below (and the links in llms.txt) and run it again.
FAQ data is read from the visible questions and answers, so the two always match.
"""
import datetime, html, json, re

BASE = "https://lighths.dev.alfinega.com"
OG = BASE + "/images/brand/share-card.jpg"
NAMES = {"index": "Home", "about": "About Us", "academics": "Academics", "admissions": "Admissions",
         "student-life": "Student Life", "news": "News", "gallery": "Gallery", "contact": "Contact"}
TYPES = {"about": "AboutPage", "contact": "ContactPage", "gallery": "CollectionPage", "news": "CollectionPage"}
SCHOOL = {
    "@type": "HighSchool", "@id": BASE + "/#school", "name": "Light High School Seguku",
    "alternateName": ["Light High School", "Light High School Sseguku"],
    "slogan": "Creativity is the Way Forward",
    "description": "An SDA-affiliated private mixed day and boarding secondary school on Seguku Hill, Wakiso District, Uganda, offering O-Level (UCE) and A-Level (UACE).",
    "url": BASE + "/", "logo": BASE + "/images/logo.jpeg", "image": OG, "foundingDate": "1999",
    "email": "lighthighschoolseguku@gmail.com", "telephone": "+256705199900",
    "address": {"@type": "PostalAddress", "streetAddress": "Seguku Hill, off Entebbe Road",
                "addressLocality": "Seguku", "addressRegion": "Wakiso District", "addressCountry": "UG"},
    "geo": {"@type": "GeoCoordinates", "latitude": 0.2312808, "longitude": 32.5383556},
    "identifier": [{"@type": "PropertyValue", "name": "EMIS number", "value": "288060"},
                   {"@type": "PropertyValue", "name": "UNEB centre number", "value": "U1247/655"}],
    "contactPoint": [
        {"@type": "ContactPoint", "contactType": "admissions", "telephone": "+256705199900", "areaServed": "UG"},
        {"@type": "ContactPoint", "contactType": "admissions", "name": "WhatsApp", "telephone": "+256783304150", "url": "https://wa.me/256783304150", "areaServed": "UG"}],
    "sameAs": ["https://www.facebook.com/Lighthighschseguku/", "https://www.instagram.com/lighthighschoolseguku/",
               "https://www.tiktok.com/@lighthighschoolseguku", "https://www.youtube.com/@lighthighschoolseguku8284"],
}


def text(s):
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", "", s))).strip()


def faqs(t):
    pairs = re.findall(r'<details class="qa-item".*?<h3>(.*?)</h3>.*?<p>(.*?)</p>', t, re.S)
    pairs += re.findall(r'<button class="accordion-button[^>]*>(.*?)</button>.*?<div class="accordion-body">(.*?)</div>', t, re.S)
    return [(text(q), text(a)) for q, a in pairs]


for page, name in NAMES.items():
    path = page + ".html"
    t = open(path, encoding="utf-8").read()
    t = re.sub(r"\s*<!-- seo:start -->.*?<!-- seo:end -->", "", t, flags=re.S)
    t = re.sub(r'\s*<script type="application/ld\+json">.*?</script>', "", t, flags=re.S)
    t = t.replace('name="twitter:card" content="summary"', 'name="twitter:card" content="summary_large_image"')
    url = BASE + ("/" if page == "index" else "/" + path)
    title = html.unescape(re.search(r"<title>(.*?)</title>", t)[1])
    desc = html.unescape(re.search(r'<meta name="description" content="(.*?)"', t)[1])
    graph = [SCHOOL if page == "index" else {"@type": "HighSchool", "@id": BASE + "/#school", "name": SCHOOL["name"], "url": BASE + "/"},
             {"@type": TYPES.get(page, "WebPage"), "@id": url + "#page", "url": url, "name": title, "description": desc,
              "inLanguage": "en-UG", "about": {"@id": BASE + "/#school"}, "isPartOf": {"@id": BASE + "/#website"}},
             {"@type": "WebSite", "@id": BASE + "/#website", "url": BASE + "/", "name": SCHOOL["name"], "publisher": {"@id": BASE + "/#school"}}]
    if page != "index":
        graph.append({"@type": "BreadcrumbList", "itemListElement": [
            {"@type": "ListItem", "position": 1, "name": "Home", "item": BASE + "/"},
            {"@type": "ListItem", "position": 2, "name": name, "item": url}]})
    qa = faqs(t)
    if qa:
        graph.append({"@type": "FAQPage", "@id": url + "#faq", "mainEntity": [
            {"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in qa]})
    data = json.dumps({"@context": "https://schema.org", "@graph": graph}, ensure_ascii=False, indent=1).replace("</", "<\\/")
    block = f"""
  <!-- seo:start -->
  <link rel="canonical" href="{url}" />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <meta property="og:url" content="{url}" />
  <meta property="og:locale" content="en_UG" />
  <meta property="og:image" content="{OG}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Two Light High School Seguku students in uniform beside the words Admissions open now" />
  <meta name="twitter:image" content="{OG}" />
  <script type="application/ld+json">
{data}
  </script>
  <!-- seo:end -->"""
    t = re.sub(r"\s*</head>", lambda m: block + "\n</head>", t, count=1)
    open(path, "w", encoding="utf-8").write(t)
    print(path, len(qa), "questions")

today = datetime.date.today().isoformat()
with open("sitemap.xml", "w") as f:
    f.write('<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n')
    for p in NAMES:
        f.write(f"  <url><loc>{BASE}/{'' if p == 'index' else p + '.html'}</loc><lastmod>{today}</lastmod></url>\n")
    f.write("</urlset>\n")
with open("robots.txt", "w") as f:
    f.write(f"# Search engines and AI assistants may read the public pages\nUser-agent: *\nAllow: /\nDisallow: /admin.php\nDisallow: /api/\n\nSitemap: {BASE}/sitemap.xml\n")
