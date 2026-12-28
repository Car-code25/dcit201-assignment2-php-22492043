# dcit201-assignment2-php-22492043
Name: Carmichael Ntim
Student ID: 22492043
GitHub Repository: https://github.com/Car-code25/dcit201-assignment2-php-22492043


Question 1 
cd q1-encapsulation
php index.php

A. Difference Between private and readonly

In PHP, private and readonly are used to control how class properties can be accessed and modified.

Private

The private visibility modifier restricts direct access to a property to the class in which it is declared.

This prevents external code from directly accessing or modifying the property.

In the StudentRecord class, the $scores property is declared private to ensure that scores can only be added through the addScore() method.

This allows the program to validate scores before storing them.

Readonly

The readonly modifier prevents a property from being reassigned after it has been initialized.

Unlike private, readonly does not determine who can access the property. Instead, it controls whether the property's value can be changed.

B. Why $studentId Is Public and Readonly

The $studentId property is declared public readonly because the student's identification number should be accessible to other parts of the program.

However, once a student record has been created, the identification number must remain unchanged.

Declaring it readonly ensures that the student's ID cannot be reassigned after initialization.

C.  Why $scores Is Private

The $scores property is private because academic scores must be protected against unauthorized modifications.

Making it private ensures that scores are added through the addScore() method.

The method validates the following conditions:

The course code follows the required format.
The score is between 0 and 100.
The course has not already been added.

This demonstrates encapsulation because the class controls access to its internal data.
Output of Question 1
<h2>Student Information</h2>Student ID: 12345678<br>Student Name: John Mensah<br><br><h3>Adding Scores</h3>bool(true)
<br>bool(true)
<br>bool(true)
<br><h3>Testing Invalid Scores</h3>Score above 100: bool(false)
<br>Duplicate course: bool(false)
<br>Bad course code: bool(false)
<br><h3>Student Results</h3>Number of courses: 3<br>Average score: 85<br>DCIT 201 Grade: A<br>MATH 121 Grade: B+<br>STAT 111 Grade: A<br><h3>Testing Empty Name</h3>Error: Name cannot be empty<br><h3>Testing Private Property</h3>Error: Cannot access private scores property.<br><h3>Testing Readonly Property</h3>Error: Cannot modify readonly student ID.<br>

  thrown in C:\Users\user\PhpstormProjects\untitled\Index.php on line 82





Question 2
cd q2-inheritance
php index.php

 Why SmartPhone Can Access $this->name but Not $this->sku

In the Product class, the $name property is declared protected, while the $sku property is declared private.

A protected property can be accessed within the class in which it is declared and by its subclasses.

Since SmartPhone inherits from ElectronicItem, which inherits from Product, it can access the protected $name property.

However, the $sku property is private.

Private properties can only be accessed directly within the class where they are declared.

Therefore, SmartPhone cannot directly access $this->sku.

Instead, it must use the public getSku() method inherited from Product.

 Why getSku() Cannot Be Overridden

The getSku() method in the Product class is declared using the final keyword.

In PHP, a final method cannot be overridden by a subclass.

This means that although FoodItem inherits the getSku() method, it cannot provide a different implementation of that method.

Attempting to override it produces a fatal error.

The purpose of declaring getSku() final is to ensure that all subclasses use the same method for retrieving the product's stock-keeping unit.

 Error Produced When Overriding getSku()

Cannot override final method Product->getSku()

Output of Question 2
Food Item 1: Canned Peas PUEYNN-40 2026-07-12
Food Item 2: Tasty tom RRIU98-20 2024-08-19
Electronic Item: Binatone Blender OUTIO-600 8
Smartphone: Samsung Galaxy Zflip GALAYIUY-4500 5  240GB
Food Item 1 expired: bool(true)
Food Item 2 expired: Not expiredbool(false)

Fatal error: Uncaught Error: Call to undefined method SmartPhone::applyDiscount() in C:\Users\user\PhpstormProjects\untitled\Index.php:108
Stack trace:
#0 {main}
  thrown in C:\Users\user\PhpstormProjects\untitled\Index.php on line 108

 



Question 3
cd q3-polymorphism
php index.php

 How checkout() Produces Different Results Without Changing Its Code

The checkout() function demonstrates polymorphism by accepting objects that implement the PaymentMethod interface.

The interface defines two methods:

getName()
getFee()

Each payment class implements these methods differently.

For example:

MobileMoney

The getFee() method calculates a fee equivalent to 1% of the transaction amount.

CardPayment

The getFee() method calculates a fee equivalent to 2.5% of the transaction amount.

CashPayment

The getFee() method returns zero because cash payments do not attract a transaction fee.

BankTransfer

The getFee() method returns a fixed transaction fee of GHS 3.50.

When an object is passed to checkout(), PHP automatically calls the appropriate implementation of getName() and getFee() for that object.

Therefore, the function produces different results depending on the payment object received.

The checkout() function does not need to use conditional statements to determine the type of payment method.

This demonstrates polymorphism because different objects can respond differently to the same method calls.

 Supporting a New Payment Method: Gift Voucher

To support a new payment method such as a gift voucher, I would create a new class called GiftVoucher.

The class would implement the PaymentMethod interface.

It would provide implementations for:

getName(): Returns the name of the payment method.
getFee(): Calculates or returns the transaction fee associated with gift voucher payments.

Once the class implements the required methods, its objects can be passed directly to the existing checkout() function.

 

The following components would not require modification:

The PaymentMethod interface.
The existing payment classes.
The checkout() function.

This is possible because the function depends on the interface rather than a particular payment class.

Consequently, new payment methods can be introduced without changing the existing checkout logic

Output of Question 3
Payment Method: MTN
Fee: GHS 2
Total: GHS 202
Amount: GHS 200
Payment Method: 3456
Fee: GHS 5
Total: GHS 205

Fatal error: Uncaught TypeError: checkout(): Argument #1 ($method) must be of type PaymentMethod, CashPayment given, called in C:\Users\user\PhpstormProjects\untitled\Index.php on line 131 and defined in C:\Users\user\PhpstormProjects\untitled\Checkout.php:3
Stack trace:
#0 C:\Users\user\PhpstormProjects\untitled\Index.php(131): checkout(Object(CashPayment), 200)
#1 {main}
  thrown in C:\Users\user\PhpstormProjects\untitled\Checkout.php on line 3



Question 4
cd q4-abstraction
php index.php

4.1 Why export() Is Declared Final

The export() method is declared final in the abstract ReportExporter class because it defines the common process used to generate reports.

The process involves:

Retrieving the column headings from the report data.
Formatting the report header.
Formatting each row of data.
Adding the report footer.
Returning the completed report.

Declaring export() final prevents subclasses from overriding this common process.

This ensures that both CSV and Markdown exporters follow the same report-generation procedure.

4.2 Why formatHeader() and formatRow() Are Abstract

The formatHeader() and formatRow() methods are declared abstract because their implementations depend on the format of the report being generated.

For example:

CsvExporter

The CSV exporter formats data by separating values with commas.

MarkdownExporter

The Markdown exporter formats data using Markdown headings and table syntax.

Although both exporters follow the same overall export process, they require different implementations of the formatting methods.

Declaring these methods abstract ensures that each concrete exporter provides its own implementation.

This demonstrates abstraction because the parent class defines the required operations without specifying every implementation detail.

4.3 Comparison of Interface, Abstract Class, and Trait
A. Interface: Exportable

The Exportable interface defines a contract that report exporters must follow.

It declares the following methods:

export(array $rows): string
getFileExtension(): string

Any concrete class implementing this interface must provide these methods, either directly or through inheritance.

The interface ensures that different exporter objects can be used through a common type.

B. Abstract Class: ReportExporter

The ReportExporter abstract class provides the common structure and functionality shared by different report exporters.

It stores information such as:

Report title
Report generation date

It also defines the common export() method.

The abstract class cannot be instantiated directly.

Instead, concrete classes such as CsvExporter and MarkdownExporter inherit from it and implement the required formatting methods.

This reduces code duplication because the common export process is written only once.

C. Trait: Timestampable

The Timestampable trait provides a reusable method called stamp().

The method accepts a date and returns a message indicating when the report was generated.


Exportable interface  -Defines the methods that exporters must provide.
ReportExporter abstract class -Provides shared report-generation functionality.
Timestampable trait -Provides reusable timestamp functionality.
CsvExporter	Implements -CSV-specific formatting.
MarkdownExporter -Implements Markdown-specific formatting.

Output of Question 4

I used AI to aid me in syntax correction and debugging.
