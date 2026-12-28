# DCIT 201 Assignment 2: OOP in PHP

**Name:** Bright Bortey Sackey
**Student ID:** 22468444
**Repository:** https://github.com/sackeybright30-blip/dcit201-assignment2-php-22468444

## How to run
You need PHP 8.1 or later. From the top folder of the repository:

```
cd q1-encapsulation && php index.php
cd ../q2-inheritance && php index.php
cd ../q3-polymorphism && php index.php
cd ../q4-abstraction && php index.php
```

## Question 1: Encapsulation

```
Record: Bright Bortey Sackey (22468444)
Average with no scores: 0
DCIT 201 = 85: added
DCIT 203 = 72.5: added
MATH 223 = 64: added
DCIT 205 = 105: rejected
DCIT 207 = -1: rejected
DCIT 201 = 90: rejected
dcit201 = 50: rejected
Courses: 3
Score for DCIT 201: 85
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for STAT 111: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private access: Cannot access private property StudentRecord::$scores
Readonly change: Cannot modify readonly property StudentRecord::$studentId
```

`private` controls **who** can reach a property: only code inside the class. `readonly` controls **how often** it can be written: once, and then never changed.

`$studentId` is public so other code can read it, and readonly so nobody can change it. `$scores` is private because it must change when courses are added, but only through `addScore()`, which checks the data first. A public array could be filled with invalid scores.

## Question 2: Inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2,000.00, 24-month warranty, 128 GB
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1,800.00, 24-month warranty, 128 GB
Rejected: Discount must be from 0 to 100.
Phone is a Product? Yes
SmartPhone
ElectronicItem
Product
```

`$name` is **protected**, so subclasses, including `SmartPhone`, can use it. `$sku` is **private** to `Product`, so only code written inside `Product` can use it. Subclasses read it through `getSku()`.

When I added a `getSku()` method to `FoodItem`, PHP reported:

```
PHP Fatal error:  Cannot override final method Product::getSku() in Products.php on line 50
```

`getSku()` is declared `final`, which stops any subclass from replacing it, so PHP refuses to run the program.

## Question 3: Polymorphism

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```

`checkout()` only knows that it receives a `PaymentMethod`. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the actual object passed in, so each object gives its own result.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`, then create one where it is needed. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

```
Student ID,Name,Score
10000001,Ama Mensah,88
10000002,Kofi Boateng,74
10000003,Esi Owusu,91
Records: 3. Generated on 2026-12-28
Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 88 |
| 10000002 | Kofi Boateng | 74 |
| 10000003 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-28
Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

`export()` is `final` because the order of the steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are abstract because each format does them differently, so every concrete subclass must write them.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is a reusable piece of code (`stamp()`) that any class can include, whether or not the classes are related.

## Use of AI tools
I used AI tools for guidance, understanding concepts and correcting errors in my code. I wrote and completed all the code myself.
