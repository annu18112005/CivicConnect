"""
Optional report helper.
Install dependency: pip install mysql-connector-python
Run from the project folder: python python/generate_reports.py
Update credentials below to match includes/config.php.
"""
import csv
import mysql.connector

conn = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="civic_management"
)
cur = conn.cursor()
cur.execute("""
    SELECT complaint_code, title, area, status, deadline, is_escalated, created_at
    FROM complaints
    ORDER BY created_at DESC
""")
with open("complaint_report.csv", "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Complaint ID", "Title", "Area", "Status", "Deadline", "Escalated", "Created"])
    writer.writerows(cur.fetchall())
print("Generated complaint_report.csv")
cur.close()
conn.close()
