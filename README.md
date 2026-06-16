# Moodle Course Timetable Block

A Moodle block plugin that displays course timetables based on calendar events. This block provides students and teachers with a clear weekly overview of course schedules, showing events grouped by day with time slots and course information.

![Course Timetable Sample View](pix/course_timetable.png)

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Permissions](#permissions)
- [Privacy](#privacy)
- [Support](#support)
- [License](#license)

---

## Overview

The **Course Timetable** block fetches calendar events from the Moodle calendar system and displays them in a structured weekly timetable format. Events are organized by day of the week, showing the course name, event title, and time slot for each scheduled activity.

This plugin is ideal for:
- Students who want a quick snapshot of their weekly schedule
- Teachers who need to view their course timings at a glance
- Administrators who want to provide timetable visibility on the dashboard

---

## Features

- **Weekly View**: Displays events for the current week (7-day lookahead)
- **Day-by-Day Organization**: Events are grouped and sorted by weekday
- **Course & Activity Visibility**: Respects Moodle's visibility settings for courses and activities
- **Dashboard Integration**: Automatically adds the block to the user's My Moodle page upon installation
- **Privacy Compliant**: Implements Moodle's privacy API with no user data stored
- **Responsive Design**: Uses Mustache templates for clean, theme-compatible rendering

---

## Requirements

| Requirement | Version |
|-------------|---------|
| Moodle | 3.9+ (2020060900) |
| PHP | 7.2+ |

---

## Installation

### Method 1: Via Git

```bash
cd /path/to/moodle/blocks
git clone https://github.com/sanjay-kumar001/calendar_course_timetable.git calendar_course_timetable
```

### Method 2: Manual Download

1. Download the plugin ZIP from the [GitHub repository](https://github.com/sanjay-kumar001/calendar_course_timetable)
2. Extract the contents to `/blocks/calendar_course_timetable/`
3. Log in to your Moodle site as an administrator
4. Go to **Site Administration → Notifications** to complete the installation

---

## Configuration

The plugin does not require any global configuration settings. Upon installation, the block is automatically added to the default My Moodle page for all users.

### Adding the Block Manually

If the block is not visible on your dashboard:

1. Turn editing on in your My Moodle page
2. Click **Add a block** in the block drawer
3. Select **Course Timetable** from the list

---

## Usage

### Viewing Your Timetable

Once the block is added to your dashboard, it automatically displays:

- **Current week's events**: Shows events from today through the next 7 days
- **Day headers**: Each day is clearly labeled with the weekday name
- **Event details**: Each event shows:
  - Course name
  - Event title
  - Start time
  - Active indicator for current/today's events

### What Events Are Displayed?

The block displays calendar events that are:
- Within the current 7-day window
- Visible to the logged-in user based on course/activity permissions
- Associated with courses, groups, or categories the user has access to

---

## Permissions

| Capability | Description | Default |
|------------|-------------|---------|
| `block/calendar_course_timetable:myaddinstance` | Add the block to the My Moodle page | Allowed for authenticated users |

---

## Privacy

This plugin is privacy-compliant with Moodle's privacy API. It **does not store any personal user data**. All data displayed is sourced from the core Moodle calendar system and respects existing privacy and visibility settings.

---

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Block not showing events | Ensure calendar events exist for the current week and are visible to the user |
| Block not appearing on dashboard | Check that the block is added to the My Moodle page (turn editing on and add it) |
| Events missing from specific courses | Verify the user has appropriate permissions to view those courses/activities |
| Installation fails | Confirm Moodle version is 3.9 or higher |

---

## Support

- **Repository**: [GitHub - sanjay-kumar001/calendar_course_timetable](https://github.com/sanjay-kumar001/calendar_course_timetable)
- **Author**: Sanjay Kumar (<sanjay.kumar001@gmail.com>)
- **Issues**: Please report issues via the [GitHub Issues](https://github.com/sanjay-kumar001/calendar_course_timetable/issues) page

---

## License

This plugin is licensed under the [GNU General Public License v3.0](https://www.gnu.org/licenses/gpl-3.0.en.html).

---

*Built for Moodle - the world's most popular learning management system.*