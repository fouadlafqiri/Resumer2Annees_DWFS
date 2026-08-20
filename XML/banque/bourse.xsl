<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

<xsl:template match="/">
    <html>
        <head>
            <title>Bourse</title>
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

            <h2>Cotations des sociétés</h2>

            <ul>
                <li>
                    <b>Code Société :</b>
                    <xsl:value-of select="bourse/societe/codeSociete"/>
                    <b>Nom Société :</b>
                    <xsl:value-of select="bourse/societe/nomSociete"/>
                </li>
            </ul>

            <h3>Cotations :</h3>

            <table>
                <tr>
                    <th>N° Cotation</th>
                    <th>Date Cotation</th>
                    <th>Valeur</th>
                </tr>

                <xsl:for-each select="bourse/societe/cotations/cotation">
                    <tr>
                        <td><xsl:value-of select="@num"/></td>
                        <td><xsl:value-of select="@dateCotation"/></td>
                        <td><xsl:value-of select="@valeurCotation"/></td>
                    </tr>
                </xsl:for-each>

            </table>

            <h3>
                Nombre total de sociétés :
                <xsl:value-of select="count(bourse/societe)"/>
            </h3>

        </body>
    </html>
</xsl:template>

</xsl:stylesheet>