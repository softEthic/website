#!/usr/bin/env python3
"""
Regenerate docs/FEATURE_STATUS.md from the feature map below and the live
GitHub project board. Needs the GitHub CLI (`gh`), signed in with the
`project` scope (`gh auth refresh -s project`).

    composer docs:status                  # or: python3 scripts/feature-status.py
    composer docs:status -- --done 30,49   # in a PR: show the issues it closes as Done

Add a row to the feature map when the plan gains a feature; each row lists
the task IDs that build it (titles look like "[DATA-CMS-01] …").
"""
import argparse
import datetime
import json
import pathlib
import re
import subprocess

REPO_SLUG = "Civic-Tech-Moncton/website"
PROJECT_OWNER = "Civic-Tech-Moncton"
PROJECT_NUMBER = "4"
REPO = f"https://github.com/{REPO_SLUG}/issues/"
ROOT = pathlib.Path(__file__).resolve().parent.parent
OUTPUT = ROOT / "docs" / "FEATURE_STATUS.md"


def gh(*args):
    return json.loads(subprocess.run(["gh", *args], check=True, capture_output=True, text=True).stdout)


def issue_numbers():
    """Task ID (e.g. DATA-CMS-01) → issue number, from titles like '[DATA-CMS-01] …'."""
    ids = {}
    for issue in gh("issue", "list", "-R", REPO_SLUG, "--state", "all", "--limit", "1000", "--json", "number,title"):
        match = re.match(r"\[([A-Z]+(?:-[A-Z]+)*(?:-\d+)?)\]", issue["title"])
        if match:
            ids[match.group(1)] = issue["number"]
    return ids


def board_statuses():
    """Issue number → board status ("Backlog" when unset)."""
    items = gh("project", "item-list", PROJECT_NUMBER, "--owner", PROJECT_OWNER, "--limit", "1000", "--format", "json")["items"]
    return {item["content"]["number"]: item.get("status") or "Backlog" for item in items if item["content"].get("number")}


parser = argparse.ArgumentParser(description=__doc__.splitlines()[1])
parser.add_argument("--done", default="", help="comma-separated issue numbers to show as Done (the issues your PR closes)")
options = parser.parse_args()

M = issue_numbers()
board = board_statuses()
for number in filter(None, options.done.split(",")):
    board[int(number)] = "Done"

# Area → [(page or global, kind, [(content / feature, [task IDs])])]
F = {
"Public website": [
  ("Header", "Global", [("Logo, navigation, Sign in / portal button", ["LND-SHELL-01"]), ("Language switch (EN/FR) and account menu", ["LND-SHELL-02"]), ("Mobile menu", ["LND-SHELL-03"])]),
  ("Footer", "Global", [("Links, social links (from `site` global), legal links", ["LND-SHELL-04"])]),
  ("Announcement banner", "Global", [("Banner from the `announcement` global", ["LND-SHELL-05"])]),
  ("Site settings & announcement (CMS globals)", "Global", [("`site` (meetup, contact email, Slack invite, socials) and `announcement`, shared with every page", ["DATA-CMS-04"])]),
  ("Bilingual site (EN/FR)", "Global", [("Language cookie, `t()` translations, French framework messages", ["PLT-APP-15"])]),
  ("SEO and error pages", "Global", [("Meta tags with Inertia `<Head>`, sitemap, robots", ["PLT-APP-12"]), ("Error pages (403, 404, 419, 500, 503)", ["PLT-APP-11"])]),
  ("Home `/`", "Page", [("Hero", ["LND-HOME-01"]), ("Volunteer call to action", ["LND-HOME-02"]), ("How we operate", ["LND-HOME-03"]), ("What drives us", ["LND-HOME-04"]), ("Impact counter", ["LND-HOME-05"]), ("Featured projects", ["LND-HOME-06"]), ("Upcoming events", ["LND-HOME-07"]), ("Final call to action", ["LND-HOME-08"]), ("CMS content (all sections)", ["DATA-CMS-05"])]),
  ("About `/about`", "Page", [("Mission and story", ["LND-ABOUT-01"]), ("How we meet", ["LND-ABOUT-02"]), ("Organizers", ["LND-ABOUT-03"]), ("Partners and sponsors", ["LND-ABOUT-04"])]),
  ("Projects `/projects`", "Page", [("List with filters", ["LND-PROJ-01"]), ("Detail: overview", ["LND-PROJ-02"]), ("Detail: team", ["LND-PROJ-03"]), ("Detail: open roles and Apply", ["LND-PROJ-04"])]),
  ("Events `/events`", "Page", [("List: upcoming/past, tags", ["LND-EVT-01"]), ("Detail: header, details, add to calendar", ["LND-EVT-02"]), ("Detail: agenda and hosts", ["LND-EVT-03"]), ("Detail: RSVP form", ["LND-EVT-04"]), ("Detail: share and preview image", ["LND-EVT-05"])]),
  ("Volunteer `/volunteer`", "Page", [("Why volunteer", ["LND-VOL-01"]), ("How joining works", ["LND-VOL-02"]), ("Skills we need", ["LND-VOL-03"]), ("FAQ", ["LND-VOL-04"]), ("Call to action", ["LND-VOL-05"])]),
  ("Contact `/contact`", "Page", [("Contact form", ["LND-CONTACT-01", "DATA-MSG-01"]), ("Location, map and social links", ["LND-CONTACT-02"])]),
  ("Legal pages (5 agreements)", "Page", [("Code of Conduct, Privacy, IP, NDA, Membership Terms template", ["LND-LEGAL-01"]), ("Final texts with versions", ["DSN-08"])]),
],
"Auth": [
  ("Sign-in backend", "Global", [("Fortify (login, logout, reset, verification)", ["PLT-AUTH-01"]), ("Block pending / suspended accounts", ["PLT-AUTH-02"]), ("Rate limiting", ["PLT-AUTH-03"]), ("Last activity (monthly active users)", ["PLT-AUTH-04"])]),
  ("Form building blocks", "Global", [("Password field with live feedback", ["AUTH-UI-01"]), ("Field validation pattern (Precognition)", ["AUTH-UI-02"])]),
  ("Register `/register`", "Page", [("Five-step wizard", ["AUTH-REG-01"]), ("Step 1: personal information and account", ["AUTH-REG-02"]), ("Step 2: motivation and availability", ["AUTH-REG-03"]), ("Step 3: skills and experience", ["AUTH-REG-04"]), ("Step 4: interests and preferences", ["AUTH-REG-07"]), ("Step 5: agreements and submit", ["AUTH-REG-08"]), ("Registration complete page", ["AUTH-REG-05"]), ("Create the pending member", ["AUTH-REG-06", "DATA-USER-01", "DATA-USER-02"])]),
  ("Login `/login`", "Page", [("Login form", ["AUTH-LOGIN-01"]), ("Pending verification screen", ["AUTH-LOGIN-02"]), ("Suspended / rejected screen", ["AUTH-LOGIN-03"]), ("Return to the intended page", ["AUTH-LOGIN-04"])]),
  ("Password and email", "Page", [("Forgot password", ["AUTH-PWD-01"]), ("Reset password", ["AUTH-PWD-02"]), ("Verify email", ["AUTH-PWD-03"]), ("Confirm password", ["AUTH-PWD-04"])]),
],
"Members": [
  ("Member layout", "Global", [("Sidebar, header, user menu", ["MBR-SHELL-01"])]),
  ("Dashboard `/member`", "Page", [("Welcome, status and Slack link", ["MBR-DASH-01"]), ("Hours summary and quick start", ["MBR-DASH-02"]), ("Upcoming events", ["MBR-DASH-03"]), ("My projects and applications", ["MBR-DASH-04"])]),
  ("QR check-in", "Page", [("Scan landing route", ["MBR-CHECKIN-01"]), ("Confirm check-in", ["MBR-CHECKIN-02"]), ("Checked-in state and check-out", ["MBR-CHECKIN-03"]), ("Error states", ["MBR-CHECKIN-04"]), ("6-digit code entry", ["MBR-CHECKIN-05"]), ("Attendance backend", ["DATA-ATT-01", "DATA-ATT-02", "DATA-ATT-03", "DATA-ATT-04"])]),
  ("My hours `/member/hours`", "Page", [("Summary and weekly chart", ["MBR-HOURS-01"]), ("History table", ["MBR-HOURS-02"]), ("Work timer", ["MBR-HOURS-03"]), ("Log past hours", ["MBR-HOURS-04"]), ("Edit / cancel pending", ["MBR-HOURS-05"]), ("Export CSV / PDF", ["MBR-HOURS-06"]), ("Hours backend", ["DATA-HRS-01", "DATA-HRS-02"])]),
  ("Profile and skills", "Page", [("Personal info and volunteer details", ["MBR-PROFILE-01"]), ("Avatar", ["MBR-PROFILE-02"]), ("Roster visibility", ["MBR-PROFILE-03"]), ("Skill cards", ["MBR-PROFILE-04"]), ("Add / edit skill", ["MBR-PROFILE-05"]), ("Instant visibility toggle", ["MBR-PROFILE-06"]), ("Skills backend", ["DATA-SKILL-01", "DATA-SKILL-02"])]),
  ("Community roster", "Page", [("Search and 3-skill filter", ["MBR-ROSTER-01"]), ("Member cards (12 per page)", ["MBR-ROSTER-02"]), ("Member profile view", ["MBR-ROSTER-03"])]),
  ("Projects and leader tools", "Page", [("My projects", ["MBR-PROJ-01"]), ("Explore open roles", ["MBR-PROJ-02"]), ("Apply and my applications", ["MBR-PROJ-03"]), ("Leader: edit project", ["MBR-PROJ-04"]), ("Leader: open roles", ["MBR-PROJ-05"]), ("Leader: review applications", ["MBR-PROJ-06"]), ("Projects backend", ["DATA-PROJ-01", "DATA-PROJ-02"])]),
  ("Playbook `/member/playbook`", "Page", [("How we work (CMS)", ["MBR-PLAYBOOK-01"])]),
  ("Settings `/member/settings`", "Page", [("Language, notifications, password, email, delete account", ["MBR-SETTINGS-01"])]),
],
"Admin": [
  ("Admin shell", "Global", [("Reusable server-side data table", ["ADM-SHELL-02"]), ("Sidebar counts and breadcrumbs", ["ADM-SHELL-01"]), ("Command palette", ["ADM-SHELL-03"]), ("Dark mode", ["PLT-APP-16"]), ("Audit log service", ["PLT-APP-13"])]),
  ("Dashboard `/admin`", "Page", [("KPI cards", ["ADM-DASH-01"]), ("Attendance and hours trends", ["ADM-DASH-02"]), ("Skill distribution", ["ADM-DASH-03"]), ("Pending actions", ["ADM-DASH-04"])]),
  ("Website content (CMS) `/admin/content`", "Page", [("CMS core: schema, storage, resolution, types", ["DATA-CMS-01", "DATA-CMS-02"]), ("Pages and globals list", ["ADM-CMS-01"]), ("Document editor (EN/FR, sections, lists)", ["ADM-CMS-02"]), ("Preview, publish, discard", ["ADM-CMS-03"]), ("Image and video pickers", ["ADM-CMS-04"]), ("Site settings global", ["ADM-CMS-05"]), ("Announcement global", ["ADM-CMS-06"])]),
  ("Media library (`/admin/content` › Media)", "Page", [("Uploads and storage rules", ["PLT-APP-09"]), ("Media model", ["DATA-CMS-03"]), ("Library page", ["ADM-MEDIA-01"])]),
  ("Members `/admin/members`", "Page", [("Members table", ["ADM-MEM-01"]), ("Member detail", ["ADM-MEM-02"]), ("Activate, suspend, role, Slack", ["ADM-MEM-03"]), ("Export CSV", ["ADM-MEM-04"])]),
  ("Verification queue", "Page", [("Pending queue", ["ADM-VER-01"]), ("Verify / reject", ["ADM-VER-02"]), ("Emails", ["ADM-VER-03"]), ("At-the-meetup mode", ["ADM-VER-04"])]),
  ("Attendance and QR", "Page", [("Sessions list", ["ADM-ATT-01"]), ("Create / edit session", ["ADM-ATT-02"]), ("Live QR display", ["ADM-ATT-03"]), ("Live attendees and corrections", ["ADM-ATT-04"]), ("Close session", ["ADM-ATT-05"])]),
  ("Volunteer hours", "Page", [("Approvals queue", ["ADM-HRS-01"]), ("Approve / adjust / reject", ["ADM-HRS-02"]), ("Reports and export", ["ADM-HRS-03"])]),
  ("Events", "Page", [("Events table", ["ADM-EVT-01"]), ("Create / edit event", ["ADM-EVT-02"]), ("RSVPs and export", ["ADM-EVT-03"])]),
  ("Projects", "Page", [("Projects table", ["ADM-PROJ-01"]), ("Create / edit project", ["ADM-PROJ-02"]), ("Team and applications", ["ADM-PROJ-03"])]),
  ("Skills, messages, settings", "Page", [("Skill dictionary", ["ADM-SKILL-01"]), ("Contact inbox", ["ADM-MSG-01"]), ("Site settings card", ["ADM-SET-01"]), ("Admins list", ["ADM-SET-02"]), ("Audit log viewer", ["ADM-SET-03"]), ("System health", ["ADM-SET-04"]), ("Email previews", ["ADM-SET-05"])]),
],
}

ICON = {"Done": "✅ Done", "In review": "👀 In review", "In progress": "🔄 In progress", "Ready": "🟢 Ready", "Backlog": "⬜ To do"}
ORDER = ["Done", "In review", "In progress", "Ready", "Backlog"]

def row_status(ids):
    states = [board.get(M[i], "Backlog") for i in ids]
    if all(s == "Done" for s in states): return "Done"
    for s in ("In review", "In progress"):
        if s in states: return s
    if any(s == "Done" for s in states): return "In progress"
    return "Ready" if all(s in ("Ready",) for s in states) else "Backlog"

lines = [
"# Feature Status",
"",
"Where every feature of the website stands, by area → page or global feature → content and features.",
"Each row links its task issues; status comes from the [project board](https://github.com/orgs/Civic-Tech-Moncton/projects/4/).",
"",
f"_Last updated: {datetime.date.today().isoformat()}. Update this file in the PR that moves a task (or regenerate it from the board)._",
"",
"**Legend:** ✅ Done · 👀 In review · 🔄 In progress · 🟢 Ready to pick up · ⬜ To do",
"",
"**Foundation (done):** repo, CI, layouts, EN/FR i18n, route map, roles, translatable database fields (`PLT-APP-18`), self-hosted fonts (`PLT-APP-20`). See [PROJECT_PLAN.md §8.0](PROJECT_PLAN.md#80-plt-platform-and-foundation-milestone-m0).",
"",
]
summary = []
for area, groups in F.items():
    rows = [(g, k, feat, ids) for g, k, feats in groups for feat, ids in feats]
    counts = {s: sum(1 for *_, ids in rows if row_status(ids) == s) for s in ORDER}
    summary.append((area, len(rows), counts))
lines += ["## Summary", "", "| Area | Features | ✅ Done | 👀 In review | 🔄 In progress | ⬜ To do |", "| --- | --- | --- | --- | --- | --- |"]
for area, total, c in summary:
    lines.append(f"| [{area}](#{area.lower().replace(' ', '-')}) | {total} | {c['Done']} | {c['In review']} | {c['In progress']} | {c['Backlog'] + c['Ready']} |")
lines.append("")
for area, groups in F.items():
    lines += [f"## {area}", "", "| Page / global | Type | Content / feature | Tasks | Status |", "| --- | --- | --- | --- | --- |"]
    for g, kind, feats in groups:
        for idx, (feat, ids) in enumerate(feats):
            tasks = ", ".join(f"[{i}]({REPO}{M[i]})" for i in ids)
            lines.append(f"| {'**'+g+'**' if idx == 0 else ''} | {kind if idx == 0 else ''} | {feat} | {tasks} | {ICON[row_status(ids)]} |")
    lines.append("")
OUTPUT.write_text("\n".join(lines) + "\n")
subprocess.run(["pnpm", "exec", "vp", "fmt", str(OUTPUT)], check=True, cwd=ROOT, capture_output=True)
print(f"Wrote {OUTPUT.relative_to(ROOT)}: {sum(t for _, t, _ in summary)} features.")
