This document provides an overview of the AVideo API, including usage examples and authentication methods. The API enables third-party applications to interact with the AVideo platform. You can use this API to build custom applications or integrate with our mobile and web applications.

## 1️⃣ Enabling the API Plugin

Ensure the **API plugin** is enabled on your AVideo installation. Access the **Info** button within the plugin settings to explore available resources. You must have admin privileges to access this information.  

Here’s an example from the demo site:  
🔗 [API Info](https://demo.avideo.com/plugin/API/info.php)  

![chrome-capture-2023-1-8](https://user-images.githubusercontent.com/18009293/217550724-0aa59b4d-3f7d-46ad-abdb-eb1da0a80c79.gif)

---

## 2️⃣ Authentication

Most API calls require user authentication. You can submit either a raw password or an encoded password:

- **Raw Password**: Use the plain password directly.
- **Encoded Password**: Use a hashed password. Password hashes are unique per website.  

To generate a hash for a password, use the `encryptPass` endpoint:  

```
https://demo.avideo.com/objects/encryptPass.json.php?pass=123
```

**Response Example:**
```json
{
    "hash": "f321d14cdeeb7cded7489f504fa8862b"
}
```

---

### 🔹 **Example API Calls**

- **Raw Password Login:**
  ```
  https://demo.avideo.com/plugin/API/get.json.php?APIName=signIn&user=admin&pass=123
  ```

- **Encoded Password Login:**
  ```
  https://demo.avideo.com/plugin/API/get.json.php?APIName=signIn&user=admin&pass=f321d14cdeeb7cded7489f504fa8862b&encodedPass=true
  ```

---

### 🛠 **Simple Reusable Login Script**
A complete PHP login script using AVideo API:

- **Authenticates users with raw or encoded passwords**
- **Stores session after successful login**
- **Includes session validation and logout functionality**

#### **📄 `login.php`**
```php
<?php
session_start();

// AVideo API Base URL
define('API_URL', 'https://demo.avideo.com/plugin/API/get.json.php');

// Function to authenticate the user
function authenticateUser($username, $password) {
    $apiUrl = API_URL . "?APIName=signIn&user=" . urlencode($username) . "&pass=" . urlencode($password);

    // Perform API request
    $response = file_get_contents($apiUrl);
    $data = json_decode($response, true);

    // Check if authentication was successful
    if (!empty($data['status']) && $data['status'] === "1") {
        $_SESSION['user'] = [
            'id' => $data['id'],
            'user' => $data['user'],
            'name' => $data['name'],
            'email' => $data['email']
        ];
        return true;
    }
    return false;
}

// Function to check if the user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user']);
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (authenticateUser($username, $password)) {
        header("Location: dashboard.php"); // Redirect to dashboard
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
```

#### **📄 `dashboard.php`**
This page **validates the session** and displays the user details:

```php
<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
<p>User: <?php echo htmlspecialchars($user['user']); ?></p>
<p>Email: <?php echo htmlspecialchars($user['email']); ?></p>

<a href="login.php?logout=true">Logout</a>

</body>
</html>
```

---

## 3️⃣ Uploading Videos via API

The API allows **third-party applications** to upload videos securely. The **Streamer** handles permissions, encoding, and security.  

🔗 Follow the guide: **[[Uploading Videos from Third-Party Applications](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications)](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications)**

---

## 4️⃣ Sample API Response (Video Data)

Example API call for fetching videos:
```
https://demo.avideo.com/plugin/API/get.json.php?APIName=video&catName=default&rowCount=1
```

**Response Example:**
```json
{
    "error": false,
    "response": {
        "rows": [
            {
                "id": 7618408,
                "title": "&zwnj;Live 24 hours",
                "channelName": "MovieclipsTrailers",
                "poster": "https://demo.avideo.com/plugin/Live/getImage.php?u=movieclips&format=jpg",
                "link": "https://demo.avideo.com/live/0/MovieclipsTrailers",
                "views_count": 0,
                "duration": "Live",
                "likes": 0,
                "dislikes": 0
            }
        ]
    }
}
```

---

## 5️⃣ Collecting Video & Ad Play Statistics

Want to **track user engagement** with videos and ads?  
🔹 Learn how to:
- **Monitor watch time, last position, and total views**
- **Track ad impressions, clicks, and completions**
- **Send data via API for analytics & reporting**

📖 **[[Developer Guide: Collecting Video & Ad Play Statistics](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics)](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics)**  

---

## 6️⃣ 🎉 **React Sample for AVideo API**

We have built a **React-based frontend sample** for AVideo!  
This project **integrates AVideo’s API** to provide a modern, responsive UI.

🔗 **Check out the GitHub Repository:**  
👉 **[[AVideo-React-Sample](https://github.com/WWBN/AVideo-React-Sample)](https://github.com/WWBN/AVideo-React-Sample)**  

**Features of the React Sample:**
✔ Full API integration for video listing & playback  
✔ Login/logout system using AVideo API  
✔ Built with **React + TailwindCSS + Vite**  
✔ Supports **Dark Mode & Responsive UI**  

🚀 **Try it out and contribute!**

---

## 7️⃣ Additional Resources

- 📌 **API Plugin Documentation**: [[AVideo API Plugin](https://github.com/WWBN/AVideo/wiki/API)](https://github.com/WWBN/AVideo/wiki/API)  
- 📤 **Upload Guide**: [[Upload Videos via API](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications)](https://github.com/WWBN/AVideo/wiki/Upload-videos-from-third-party-applications)  
- 📊 **Statistics Guide**: [[Tracking Video & Ad Performance](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics)](https://github.com/WWBN/AVideo/wiki/Developer-Guide:-Collecting-Video-and-Ad-Play-Statistics)  

---

## 🤝 Contributing  
Contributions are welcome! Submit a **pull request** or open an **issue** if you have suggestions.  

👨‍💻 Developed by [[Daniel Neto](https://github.com/DanielnetoDotCom)](https://github.com/DanielnetoDotCom)  
```

