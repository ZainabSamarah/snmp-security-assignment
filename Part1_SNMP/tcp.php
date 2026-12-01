<?php

$host = "127.0.0.1";
$community = getenv("SNMP_COMMUNITY") ?: "public";

$names = [
    1 => ["tcpRtoAlgorithm", "Algorithm used to determine the retransmission timeout."],
    2 => ["tcpRtoMin", "Minimum retransmission timeout in milliseconds."],
    3 => ["tcpRtoMax", "Maximum retransmission timeout in milliseconds."],
    4 => ["tcpMaxConn", "Maximum number of TCP connections supported; -1 means dynamic or unknown."],
    5 => ["tcpActiveOpens", "TCP connections successfully opened by active open."],
    6 => ["tcpPassiveOpens", "TCP connections successfully opened by passive open."],
    7 => ["tcpAttemptFails", "TCP connection attempts that failed."],
    8 => ["tcpEstabResets", "Established TCP connections reset."],
    9 => ["tcpCurrEstab", "Current TCP connections in ESTABLISHED or CLOSE-WAIT."],
    10 => ["tcpInSegs", "TCP segments received, including errors."],
    11 => ["tcpOutSegs", "TCP segments sent, excluding retransmissions."],
    12 => ["tcpRetransSegs", "TCP segments retransmitted."],
    13 => ["tcpConnTable", "TCP connection table; intentionally excluded by the assignment."],
    14 => ["tcpInErrs", "TCP segments received in error."],
    15 => ["tcpOutRsts", "TCP reset segments sent."]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>SNMP - TCP Group</title>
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
        <strong><?php echo htmlspecialchars($community, ENT_QUOTES, "UTF-8"); ?></strong>
    </div>

</div>

    <h2>TCP Group</h2>

<a href="index.php">System Group</a>
<a href="tcp.php">TCP Statistics</a>
    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Object Name</th>
            <th>OID</th>
            <th>Description</th>
            <th>Value</th>
        </tr>

        <?php for ($i = 1; $i <= 15; $i++): ?>

            <?php

            if ($i == 13) {
                continue;
            }

            $oid = "1.3.6.1.2.1.6." . $i . ".0";

            $value = snmp2_get(
                $host,
                $community,
                $oid
            );

            ?>

            <tr>

                <td><?php echo $i; ?></td>

                <td><?php echo htmlspecialchars($names[$i][0], ENT_QUOTES, "UTF-8"); ?></td>

                <td><?php echo $oid; ?></td>

                <td><?php echo htmlspecialchars($names[$i][1], ENT_QUOTES, "UTF-8"); ?></td>

                <td>
                    <?php
                    echo $value === false
                        ? "Unavailable"
                        : htmlspecialchars(
                            $value,
                            ENT_QUOTES,
                            "UTF-8"
                        );
                    ?>
                </td>

            </tr>

        <?php endfor; ?>

    </table>

</body>
</html>
