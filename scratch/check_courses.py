import sqlite3
conn = sqlite3.connect("database/database.sqlite")
c = conn.cursor()
for row in c.execute("SELECT id, code, name, kelas, quota, enrolled FROM courses"):
    print(row)
