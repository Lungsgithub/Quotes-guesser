import mariadb
import emoji
import re

config = {
    'user': 'root',
    'password': '',
    'host': '127.0.0.1',
    'port': 3306,
    'database': 'discord_db'
}

def is_only_emoji(text):
    # Remove whitespace
    stripped = text.strip()

    # Remove all emojis from the string
    text_no_emoji = emoji.replace_emoji(stripped, replace='')

    # If after removing emojis nothing remains, it's only emojis (or empty)
    return len(text_no_emoji) == 0

conn = mariadb.connect(**config)
cursor = conn.cursor()

cursor.execute("SELECT id, content FROM messages")
rows = cursor.fetchall()

ids_to_delete = [row[0] for row in rows if is_only_emoji(row[1])]

if ids_to_delete:
    format_strings = ",".join(["%s"] * len(ids_to_delete))
    cursor.execute(f"DELETE FROM messages WHERE id IN ({format_strings})", tuple(ids_to_delete))
    conn.commit()

cursor.close()
conn.close()
