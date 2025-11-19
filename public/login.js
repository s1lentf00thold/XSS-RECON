async function login() {
    const username = document.getElementById("username").value;

    // Fake quantum signature
    const privateKey = "QUANTUM_KEY_WILL_BE_FETCHED";

    const signature = btoa(username + "|ADMIN|" + privateKey);

    const res = await fetch(`/login.php`, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ username, signature })
    });

    const data = await res.json();
    alert(data.message);
}
