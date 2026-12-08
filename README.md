XSSRecon
This is a simple Python script designed to test for Cross-Site Scripting (XSS) vulnerabilities in a specific URL. It works by injecting common XSS payloads and checking whether they are successfully executed on the target page.

How It Works
The script follows these steps to test a URL for XSS vulnerabilities:

The user enters the target URL.

The script loads a list of common XSS payloads from a text file.

For each payload, the script injects it into the URL and sends a GET request.

If the payload is successfully executed on the page, the script marks it as successful.

After completing the tests, the script displays the successful XSS payloads and asks the user whether they want to save them to a file.

Usage
Clone the repository to your local environment.

Open a terminal and navigate to the script's directory.

Run the script using the following command:


```
python3 xsstest.py
```
When prompted, enter the target URL.

The script will automatically test the URL for potential XSS vulnerabilities and display the results.

Requirements
The script requires the Python requests library to send HTTP requests.

Install it using:

```
pip install requests
```
