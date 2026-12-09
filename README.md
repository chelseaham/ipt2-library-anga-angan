# SLCB Library Catalog — IPT 2 Week 2 Take-Home Lab

## Student Information
- **Name:** Chelsea Ham L. Anga-angan
- **Section:** 3A
- **Subject:** Integrative Programming and Technologies 2
- **School:** St. Louis College of Bulanao

## Project Files
| File | Description |
|---|---|
| `fixed.json` | Corrected JSON from Part 1 |
| `books.json` | Eight-book catalog with nested shelf objects and genre arrays |
| `catalog.php` | Displays the catalog as an HTML table |
| `books-api.php` | Returns JSON and supports genre/availability filters |
| `books-db.php` | Reads the MySQL table and returns the same JSON structure |
| `books.sql` | Creates and populates the MySQL `books` table |
| `README.md` | Student information, error table, screenshots, and reflections |

## Part 1 — JSON Error Table

| Line | Error | Fix |
|---:|---|---|
| 3 | Key uses single quotes | Change `'location'` to `"location"` |
| 9 | `True` is not a valid JSON boolean | Change `True` to `true` |
| 10 | Number has a leading zero | Change `03` to `3` |
| 11 | Trailing comma in the array | Remove the comma after `"Classic"` |
| 12 | Trailing comma after the last object property | Remove the comma after the `genres` array |
| 14 | Object key is not enclosed in double quotes | Change `isbn` to `"isbn"` |
| 16 | JavaScript-style comment is not allowed in JSON | Remove `// sequel of Noli` |
| 18 | Missing comma between object properties | Add a comma after `2` |

The corrected file is `fixed.json`. It keeps the original library, location, and two book records while correcting the eight syntax errors.

## Part 2 — `books.json`
The catalog contains eight books. Every book includes all required fields with the specified JSON data types. It includes more than three genres, shared genres, two borrowed books, `null` subtitles, genre arrays, and nested shelf objects.

**Screenshot — JSON validator (required):**
- [Insert a screenshot showing `fixed.json` passes a JSON validator.]
- [Insert a screenshot showing `books.json` passes a JSON validator.]

## Part 3 — `catalog.php`

Run using XAMPP with Apache enabled, then open:

`http://localhost/ipt2-library-anga-angan/catalog.php`

**Required screenshots:**
- [Insert screenshot of the working catalog table, including totals.]
- [For the error test, temporarily remove a comma in `books.json`, reload the page, and insert a screenshot showing the `Invalid JSON:` message. Restore the valid `books.json` afterward.]

## Part 4 — `books-api.php`

Open the following requests in Postman. The API returns a JSON object with `count` and `books`.

| Test | Request |
|---|---|
| All books | `GET http://localhost/ipt2-library-anga-angan/books-api.php` |
| Poetry | `GET http://localhost/ipt2-library-anga-angan/books-api.php?genre=Poetry` |
| Available | `GET http://localhost/ipt2-library-anga-angan/books-api.php?available=true` |
| Available Classic | `GET http://localhost/ipt2-library-anga-angan/books-api.php?genre=Classic&available=true` |

**Required screenshots:** Insert one Postman screenshot for each of the four requests. Each screenshot should show the successful status code, response body, and `Content-Type: application/json` response header.

## Part 5 — MySQL and `books-db.php`

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Import `books.sql`. It creates/uses the `ipt2` database, creates the `books` table, and inserts eight records.
4. Open `http://localhost/ipt2-library-anga-angan/books-db.php` or send that URL as a GET request in Postman.

The PHP code converts database strings into the required JSON types: year/copies/floor become integers, availability becomes a boolean, genres become an array, and shelf becomes a nested object.

**Required screenshots:**
- [Insert Postman screenshot of the successful `books-db.php` response.]
- [Stop MySQL in XAMPP, send the same request again, and insert a screenshot showing HTTP 500 and `{"error":"Database connection failed"}`. Restart MySQL afterward.]

**Database export:** `books.sql` is included in this folder. If your instructor requires an export made directly from phpMyAdmin, export the `books` table there and replace this file with that export.

## Reflection Questions

### 1. Why does `books-api.php` send a `Content-Type: application/json` header, but `catalog.php` does not?
`books-api.php` sends JSON data for other programs to read, so the header tells the client how to interpret the response. `catalog.php` displays a normal HTML webpage, so the browser should interpret its output as HTML instead.

### 2. In Part 5, why did you have to convert `"1"` to `true` and `"Poetry,Classic"` to an array before sending the JSON?
Values retrieved from MySQL are commonly returned as strings, but the required JSON structure uses a boolean for `available` and an array for `genres`. Converting them preserves the correct data types and makes the database API match the JSON catalog structure from Part 2.

### 3. What would happen to another program reading your API if you forgot `array_values()` after filtering?
After `array_filter()`, the original numeric array keys may have gaps. When encoded, PHP may represent that result as a JSON object instead of a JSON array, which can cause another program expecting a list to process the response incorrectly.

## Final Submission Checklist

- [x] All seven required files are included in this folder.
- [x] `fixed.json` contains the eight corrections.
- [x] `books.json` contains eight books and the required nested data.
- [x] PHP files implement the requested catalog and JSON endpoints.
- [x] `books.sql` creates and populates the database table.
- [ ] Add the actual screenshots listed above after testing in XAMPP, a JSON validator, and Postman.
- [ ] Confirm your section is filled in.
- [ ] Push this folder to your GitHub repository.
- [ ] Submit your GitHub repository link in the LMS.

## Setup Notes
This project uses the lab's specified local MySQL connection: host `localhost`, user `root`, blank password, database `ipt2`. If your local XAMPP MySQL account has a different password, update the connection line in `books-db.php` to match your own local configuration.

