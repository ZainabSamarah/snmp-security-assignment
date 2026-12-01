<?php

$host = "127.0.0.1";
$community = getenv("SNMP_COMMUNITY") ?: "public";

$names = [
    1 => "sysDescr",
    2 => "sysObjectID",
    3 => "sysUpTime",
    4 => "sysContact",
    5 => "sysName",
    6 => "sysLocation",
    7 => "sysServices"
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $value = trim((string) ($_POST["value"] ?? ""));

    if (in_array($id, [4, 5, 6], true) && $value !== "") {

        $oid = "1.3.6.1.2.1.1." . $id . ".0";

        $result = snmp2_set(
            $host,
            $community,
            $oid,
            "s",
            $value
        );

        if ($result) {
            $message = "Updated successfully!";
        } else {
            $message = "Update failed. Check that SNMP write access is enabled for the configured agent.";
        }
    } else {
        $message = "Only sysContact, sysName, and sysLocation can be changed; enter a non-empty value.";
    }
}

function escape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SNMP - System Group</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>SNMP Manager</h1>
    <div class="info-cards">

    <div class="info-card">
        <span>Agent IP Address</span>
        <strong>127.0.0.1</strong>
    </div>

    <div class="info-card">
        <span>Protocol</span>
        <strong>SNMP v2c</strong>
    </div>

    <div class="info-card">
        <span>Community</span>
        <strong><?php echo escape($community); ?></strong>
    </div>

</div>

    <h2>System Group</h2>
    <a href="index.php">System Group</a>
<a href="tcp.php">TCP Statistics</a>

    <p><?php echo escape($message); ?></p>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Object Name</th>
            <th>OID</th>
            <th>Value</th>
            <th>Edit</th>
        </tr>

        <?php foreach ($names as $id => $name): ?>

            <?php
            $oid = "1.3.6.1.2.1.1." . $id . ".0";

            $value = snmp2_get(
                $host,
                $community,
                $oid
            );
            ?>

            <tr>

                <td><?php echo $id; ?></td>

                <td><?php echo $name; ?></td>

                <td><?php echo $oid; ?></td>

                <td>
                    <?php
                    echo $value === false
                        ? "Unavailable"
                        : escape($value);
                    ?>
                </td>

                <td>

                    <?php if (in_array($id, [4, 5, 6], true)): ?>

                        <form method="POST">

                            <input type="hidden"
                                   name="id"
                                   value="<?php echo $id; ?>">

                            <input type="text"
                                   name="value"
                                   required
                                   maxlength="255"
                                   placeholder="New value">

                            <button type="submit">
                                Update
                            </button>

                        </form>

                    <?php else: ?>

                        Read Only

                    <?php endif; ?>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
