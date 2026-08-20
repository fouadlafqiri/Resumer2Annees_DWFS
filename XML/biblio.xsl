<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet 
    version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <!-- Template principal -->
    <xsl:template match="/">
        <html>

            <body>
                <h1>Liste des étudiants et livres empruntés</h1>

                <table>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Âge</th>
                        <th>ID Livre</th>
                        <th>Titre</th>
                        <th>Date Emprunt</th>
                    </tr>

                    <!-- Boucle sur les étudiants -->
                    <xsl:for-each select="biblio/etudiant">
                        <!-- Boucle sur les livres -->
                        <xsl:for-each select="livre">
                            <tr>
                                <td><xsl:value-of select="../@nom"/></td>
                                <td><xsl:value-of select="../@prenom"/></td>
                                <td><xsl:value-of select="../@age"/></td>
                                <td><xsl:value-of select="@id"/></td>
                                <td><xsl:value-of select="@titre"/></td>
                                <td><xsl:value-of select="@dateEmpreint"/></td>
                            </tr>
                        </xsl:for-each>
                    </xsl:for-each>

                </table>
            </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
    