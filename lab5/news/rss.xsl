<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
    <xsl:output method="html" encoding="UTF-8" indent="yes"/>

    <xsl:template match="/">
        <html lang="ru">
            <head>
                <meta charset="UTF-8"/>
                <meta name="viewport" content="width=device-width, initial-scale=1"/>
                <title><xsl:value-of select="/rss/channel/title"/> — RSS-лента</title>
                <style>
                    * { box-sizing: border-box; }
                    body {
                        margin: 0;
                        padding: 40px 20px;
                        font-family: "Segoe UI", Arial, sans-serif;
                        color: #111827;
                        background: linear-gradient(160deg, #eef2ff 0%, #f8fafc 45%, #f1f5f9 100%);
                        min-height: 100vh;
                    }
                    .wrap {
                        max-width: 860px;
                        margin: 0 auto;
                        background: #ffffff;
                        border: 1px solid #e5e7eb;
                        border-radius: 16px;
                        box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
                        overflow: hidden;
                    }
                    .header {
                        padding: 34px 38px 30px;
                        background: linear-gradient(135deg, #1e3a8a 0%, #3b5bdb 55%, #4f46e5 100%);
                        color: #ffffff;
                    }
                    .badge {
                        display: inline-block;
                        padding: 4px 10px;
                        border: 1px solid rgba(255, 255, 255, 0.45);
                        border-radius: 999px;
                        font-size: 12px;
                        font-weight: 600;
                        letter-spacing: 0.08em;
                        text-transform: uppercase;
                    }
                    h1 {
                        margin: 14px 0 10px;
                        font-size: 30px;
                        line-height: 1.2;
                    }
                    .lead {
                        margin: 0;
                        max-width: 640px;
                        color: rgba(255, 255, 255, 0.82);
                        font-size: 14px;
                        line-height: 1.6;
                    }
                    .actions {
                        margin-top: 22px;
                        display: flex;
                        flex-wrap: wrap;
                        gap: 10px;
                    }
                    .btn {
                        display: inline-block;
                        padding: 9px 16px;
                        border-radius: 8px;
                        background: #ffffff;
                        color: #1e3a8a;
                        font-size: 14px;
                        font-weight: 600;
                        text-decoration: none;
                    }
                    .btn:hover { background: #eef2ff; }
                    .btn.ghost {
                        background: transparent;
                        color: #ffffff;
                        border: 1px solid rgba(255, 255, 255, 0.45);
                    }
                    .btn.ghost:hover { background: rgba(255, 255, 255, 0.12); }
                    main { padding: 28px 38px 8px; }
                    .count {
                        margin: 0 0 18px;
                        color: #6b7280;
                        font-size: 13px;
                        text-transform: uppercase;
                        letter-spacing: 0.06em;
                    }
                    .item {
                        padding: 20px 0 22px;
                        border-top: 1px solid #e5e7eb;
                    }
                    .item:first-of-type { border-top: none; }
                    .meta {
                        display: flex;
                        flex-wrap: wrap;
                        align-items: center;
                        gap: 10px;
                        margin-bottom: 8px;
                    }
                    .category {
                        display: inline-block;
                        padding: 3px 9px;
                        border-radius: 999px;
                        background: #eef2ff;
                        color: #3730a3;
                        font-size: 12px;
                        font-weight: 600;
                    }
                    .date {
                        color: #6b7280;
                        font-size: 13px;
                    }
                    h2 {
                        margin: 0 0 8px;
                        font-size: 20px;
                        line-height: 1.35;
                    }
                    h2 a {
                        color: #111827;
                        text-decoration: none;
                    }
                    h2 a:hover { color: #3b5bdb; }
                    .description {
                        margin: 0 0 10px;
                        color: #374151;
                        font-size: 15px;
                        line-height: 1.65;
                        white-space: pre-line;
                    }
                    .more {
                        color: #3b5bdb;
                        font-size: 14px;
                        font-weight: 600;
                        text-decoration: none;
                    }
                    .more:hover { text-decoration: underline; }
                    .empty {
                        padding: 26px 0 34px;
                        color: #6b7280;
                    }
                    .footer {
                        margin-top: 10px;
                        padding: 20px 38px 26px;
                        border-top: 1px solid #e5e7eb;
                        background: #fbfcff;
                        color: #6b7280;
                        font-size: 13px;
                        line-height: 1.6;
                    }
                    .footer p { margin: 4px 0; }
                    .footer a { color: #3b5bdb; text-decoration: none; }
                    .footer a:hover { text-decoration: underline; }
                    code {
                        padding: 1px 5px;
                        border-radius: 4px;
                        background: #f1f5f9;
                        color: #334155;
                        font-size: 12px;
                    }
                    @media (max-width: 640px) {
                        body { padding: 16px 10px; }
                        .header { padding: 26px 22px 24px; }
                        main { padding: 22px 22px 6px; }
                        .footer { padding: 18px 22px 22px; }
                        h1 { font-size: 24px; }
                        h2 { font-size: 18px; }
                    }
                </style>
            </head>
            <body>
                <div class="wrap">
                    <header class="header">
                        <div class="badge">RSS 2.0</div>
                        <h1><xsl:value-of select="/rss/channel/title"/></h1>
                        <p class="lead">
                            Это машиночитаемая RSS-лента. RSS-ридеры и сервисы подписки
                            получают из неё исходный XML, а браузер показывает
                            эту же ленту в удобном виде с помощью XSLT-оформления.
                        </p>
                        <div class="actions">
                            <a class="btn" href="{/rss/channel/link}">Открыть новостную ленту</a>
                            <a class="btn ghost" href="rss.xml" download="rss.xml">Скачать XML</a>
                        </div>
                    </header>

                    <main>
                        <xsl:choose>
                            <xsl:when test="/rss/channel/item">
                                <p class="count">
                                    Новостей в ленте:
                                    <xsl:value-of select="count(/rss/channel/item)"/>
                                </p>
                                <xsl:for-each select="/rss/channel/item">
                                    <article class="item">
                                        <div class="meta">
                                            <span class="category"><xsl:value-of select="category"/></span>
                                            <span class="date">
                                                <xsl:call-template name="format-date">
                                                    <xsl:with-param name="date" select="pubDate"/>
                                                </xsl:call-template>
                                            </span>
                                        </div>
                                        <h2><a href="{link}"><xsl:value-of select="title"/></a></h2>
                                        <p class="description"><xsl:value-of select="description"/></p>
                                        <a class="more" href="{link}">Читать полностью &#8594;</a>
                                    </article>
                                </xsl:for-each>
                            </xsl:when>
                            <xsl:otherwise>
                                <p class="empty">В ленте пока нет новостей.</p>
                            </xsl:otherwise>
                        </xsl:choose>
                    </main>

                    <footer class="footer">
                        <p>
                            Файл <code>rss.xml</code> формируется автоматически классом
                            <code>NewsDB</code> при добавлении и удалении новостей.
                        </p>
                        <p>
                            <a href="../">Лабораторная работа №5</a> ·
                            <a href="../../">Все лабораторные</a>
                        </p>
                    </footer>
                </div>
            </body>
        </html>
    </xsl:template>

    <xsl:template name="format-date">
        <xsl:param name="date"/>
        <xsl:variable name="day" select="substring($date, 6, 2)"/>
        <xsl:variable name="mon" select="substring($date, 9, 3)"/>
        <xsl:variable name="year" select="substring($date, 13, 4)"/>
        <xsl:variable name="time" select="substring($date, 18, 5)"/>
        <xsl:variable name="month">
            <xsl:choose>
                <xsl:when test="$mon = 'Jan'">01</xsl:when>
                <xsl:when test="$mon = 'Feb'">02</xsl:when>
                <xsl:when test="$mon = 'Mar'">03</xsl:when>
                <xsl:when test="$mon = 'Apr'">04</xsl:when>
                <xsl:when test="$mon = 'May'">05</xsl:when>
                <xsl:when test="$mon = 'Jun'">06</xsl:when>
                <xsl:when test="$mon = 'Jul'">07</xsl:when>
                <xsl:when test="$mon = 'Aug'">08</xsl:when>
                <xsl:when test="$mon = 'Sep'">09</xsl:when>
                <xsl:when test="$mon = 'Oct'">10</xsl:when>
                <xsl:when test="$mon = 'Nov'">11</xsl:when>
                <xsl:when test="$mon = 'Dec'">12</xsl:when>
                <xsl:otherwise><xsl:value-of select="$mon"/></xsl:otherwise>
            </xsl:choose>
        </xsl:variable>
        <xsl:value-of select="concat($day, '.', $month, '.', $year, ', ', $time)"/>
    </xsl:template>
</xsl:stylesheet>
