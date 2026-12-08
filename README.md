## XSSRecon

XSSRecon is a lightweight Python-based tool developed to identify potential Cross-Site Scripting (XSS) vulnerabilities in web applications. It works by testing a target URL with a collection of commonly used XSS payloads and analyzing the responses to identify possible injection points.

Working Process

The tool performs the following operations during an XSS scan:

The user provides the URL of the website they want to test.
A predefined collection of XSS payloads is loaded from an external text file.
Each payload is added to the target URL, and an HTTP GET request is sent using Python's requests library.
The tool examines the server's response to check whether the injected payload appears to be reflected.
Once all payloads have been tested, the results are displayed, allowing the user to save the identified payloads into a separate file.
Installation and Usage

Follow these steps to get started with XSSRecon:

Download or clone the project repository to your local machine.
Open a terminal and move into the project folder.
Install the required Python dependency.
Start the program by running:
```
python3 xsstest.py
```
Enter the website URL when the program requests it.
The tool will begin testing the supplied URL and display the results after completing the scan.
Dependencies

XSSRecon uses the Python requests package to communicate with web servers and send HTTP requests.

Install the required package with:

```
pip install requests
```
