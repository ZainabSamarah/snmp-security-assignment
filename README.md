# SNMP Manager and Security Lab

A PHP SNMP manager and Windows OpenSSL command-line lab, completed for a Computer Networks course assignment. The project demonstrates SNMP monitoring and selected writable system objects, plus public-key certificate generation, shared-key encryption, and SHA-256 file comparison.

## Features

- Reads the SNMPv2c System Group values from a configurable agent, omitting sysServices as requested in the assignment.
- Offers updates only for sysContact, sysName, and sysLocation.
- Displays TCP scalar statistics and skips the TCP connection table.
- Generates a 2048-bit RSA private key, self-signed certificate, and extracted public key.
- Demonstrates AES-256-CBC encryption/decryption with PBKDF2 and verifies the result with byte comparison and SHA-256 digests.
- Includes a one-click local PHP server launcher for Windows.

## Run the SNMP manager

Requirements: PHP for Windows with its SNMP extension enabled, a configured SNMP agent, and OpenSSL for the security scripts.

1. Configure the agent to accept SNMPv2c requests from localhost and set a community with the needed permissions.
2. Run run_snmp.bat. Enter the community string when prompted; the default is public for a lab setup.
3. Open http://127.0.0.1:8501/index.php. Keep the server window open while using the pages.
4. Use the TCP Statistics link to view TCP group scalars.

For a local Windows setup, enable the SNMP Service and configure the community in the service's Security tab. SNMPv2c does not encrypt community strings and should only be used in an isolated lab.

## Security exercises

Open a terminal in Part2_Security.

### Generate a certificate and keys

Run gen_cpp.bat YourName and enter your own name, father/surname, registration number, university, department/branch, and country code when prompted. The script uses the registration number and father/surname in the organization field. It creates:

- YourNamePrivateKey.pem
- YourNameCertificate.pem
- YourNamePublicKey.pem

Keep the private key private. Share only the certificate or public key. Do not publish generated identity files.

### Encrypt and verify a file

Run encdec.bat test.txt YourName. The script generates a 32-byte random key, encrypts with AES-256-CBC and PBKDF2, hashes both source and decrypted files with SHA-256, and compares the files and hashes.

Generated .pem, .hex, .enc, .dec, and .sha256 files are excluded from Git because some contain private keys, shared secrets, identity information, or generated lab output.

The CBC-plus-hash sequence is an educational exercise. A plain digest does not authenticate a file against an attacker; production systems should use authenticated encryption or an HMAC with a separately protected key.

## CV summary

**Computer Networks Security Lab | PHP, SNMPv2c, OpenSSL, Windows Batch**

- Built a PHP SNMP manager to query System and TCP MIB-II objects and update selected system fields.
- Automated RSA key/certificate creation and AES-256-CBC plus SHA-256 file-integrity checks with Windows batch scripts.
- Configured a local SNMP agent and validated encrypted/decrypted file equality and digest equality.

## Project layout

- Part1_SNMP/: PHP SNMP manager pages and stylesheet.
- Part2_Security/: OpenSSL batch scripts and a non-personal sample input file.
- run_snmp.bat: local Windows launcher.
