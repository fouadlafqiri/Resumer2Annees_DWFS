<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:template match="/">
        <html>
            <head>
                <title>Rendez-vous</title>
                <style>
                    table{
                        border-collapse: collapse;
                    }
                </style>
            </head>
            <body>
                <h2>Listes rendez-vous</h2>
                <table>
                    <tr>
                        <th>Patient</th>    
                        <th>Medecin</th>
                        <th>Date</th>
                        <th>Etat</th>    
                    </tr>
                    <xsl:for-each select="medecin">
                        <xsl:for-each select="patient">
                            <tr>
                                <td><xsl:value-of select="nom"/></td>
                                <td><xsl:value-of select="../nom"/></td>
                                <td><xsl:value-of select="date"/></td>
                                <td><xsl:value-of select="etat"/></td>
                            </tr>
                        </xsl:for-each>
                    </xsl:for-each>
                </table>
            </body>
        </html>
    </xsl:template>
</xsl:stylesheet>
