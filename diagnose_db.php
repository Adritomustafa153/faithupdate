<?php
include 'db.php';

echo "<h2>Database Structure Diagnosis</h2>";

// Check the agents table structure
$result = $conn->query("DESCRIBE agents");
echo "<h3>Agents Table Structure:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['Field']}</td>";
    echo "<td>{$row['Type']}</td>";
    echo "<td>{$row['Null']}</td>";
    echo "<td>{$row['Key']}</td>";
    echo "<td>{$row['Default']}</td>";
    echo "<td>{$row['Extra']}</td>";
    echo "</tr>";
}
echo "</table>";

// Check existing AgentsIDs
echo "<h3>Existing Agents IDs:</h3>";
$result = $conn->query("SELECT AgentsID FROM agents ORDER BY AgentsID DESC LIMIT 10");
echo "<ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>{$row['AgentsID']}</li>";
}
echo "</ul>";

// Check for duplicates
echo "<h3>Duplicate Agents IDs:</h3>";
$result = $conn->query("SELECT AgentsID, COUNT(*) as count FROM agents GROUP BY AgentsID HAVING count > 1");
if ($result->num_rows > 0) {
    echo "<p>Found duplicates:</p>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>{$row['AgentsID']} (count: {$row['count']})</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No duplicate IDs found.</p>";
}

$conn->close();
?>