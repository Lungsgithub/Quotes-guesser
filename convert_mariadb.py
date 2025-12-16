import json
import mariadb
import re
from datetime import datetime

# ---- XAMPP MariaDB connection ----
config = {
    'user': 'root',
    'password': '',         # default XAMPP MariaDB password (usually empty)
    'host': '127.0.0.1',    # use 127.0.0.1 to avoid socket issues on Linux
    'port': 3306,
    'database': 'discord_db'
}

def extract_detected_author(content, discord_author_name):
    lines = content.strip().split("\n")
    last_line = lines[-1].strip() if lines else ""

    if not last_line:
        return discord_author_name

    if last_line.startswith("-"):
        # Everything after dash is the detected author (trim leading spaces)
        detected = last_line[1:].strip()
    else:
        # Entire last line is detected author
        detected = last_line

    # Handle "ich" special cases (case insensitive)
    lowered = detected.lower()
    if lowered == "ich":
        return discord_author_name
    elif lowered.startswith("ich "):
        # Replace "ich" part with discord author, keep rest of string after space
        return discord_author_name + detected[3:]

    # Otherwise, detected author as-is
    return detected



# Connect to MariaDB
conn = mariadb.connect(**config)
cursor = conn.cursor()

# Load JSON file and get messages array
with open("messages.json", "r", encoding="utf8") as f:
    full_data = json.load(f)
    data = full_data["messages"]  # <--- IMPORTANT: get the messages array

for msg in data:
    msg_id = msg["id"]
    ts_raw = msg["timestamp"]

    # Convert timestamp ISO string to MySQL DATETIME format
    ts = datetime.fromisoformat(ts_raw.replace("Z", "+00:00")).strftime("%Y-%m-%d %H:%M:%S")

    discord_author_name = msg["author"]["name"]
    discord_author_id = msg["author"]["id"]
    content = msg["content"]

    detected_author = extract_detected_author(content, discord_author_name)

    # Insert Discord author (ignore if exists)
    cursor.execute(
        "INSERT IGNORE INTO authors (discord_id, name) VALUES (?, ?)",
        (discord_author_id, discord_author_name)
    )

    # Insert detected author if different (discord_id is NULL for detected-only)
    if detected_author != discord_author_name:
        cursor.execute(
            "INSERT IGNORE INTO authors (discord_id, name) VALUES (?, ?)",
            (None, detected_author)
        )

    # Insert message or update content if already exists
    cursor.execute("""
        INSERT INTO messages (id, timestamp, discord_author_id, detected_author, content)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE content=VALUES(content)
    """, (msg_id, ts, discord_author_id, detected_author, content))

conn.commit()
cursor.close()
conn.close()
