<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
<xsl:template match="/">
    <html>
        <head>
            <title>Opérateurs</title>
            <style>
                table {
                    border-collapse: collapse;
                    width: 90%;
                    margin-bottom: 30px;
                }
                th, td {
                    border: 1px solid black;
                    padding: 8px;
                    text-align: center;
                }
                th {
                    background-color: #ddd;
                }
            </style>
        </head>
        <body>
            <h1>Liste des Clients</h1>
                    
            <!-- Parcours des clients -->
            <xsl:for-each select="operateur/client">
                <h2>Client : <xsl:value-of select="@nom"/> (Code: <xsl:value-of select="@code"/>)</h2>

                <table>
                    <tr>
                        <th>Num Abonnement</th>
                        <th>Type</th>
                        <th>Date Abonnement</th>
                        <th>Montant total des factures</th>
                    </tr>

                    <!-- Parcours des abonnements -->
                    <xsl:for-each select="abonnement">
                        <tr>
                            <td><xsl:value-of select="@num"/></td>
                            <td><xsl:value-of select="@type"/></td>
                            <td><xsl:value-of select="@dateAb"/></td>
                            <td><xsl:value-of select="sum(facture/@montant)"/></td>
                        </tr>
                    </xsl:for-each>
                </table>
            </xsl:for-each>
        </body>
    </html>
</xsl:template>
</xsl:stylesheet>