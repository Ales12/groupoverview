# Gruppen und Geschlecht zählen und Gruppenübersicht
Automatische Zählung von Geschlecht und Gruppen auf Index + Gruppenübersicht. Zudem werden Charaktere und Spieler gezählt. Gäste können von der Übersicht ausgeschlossen werden. Das Avatar für Gäste oder wenn eins fehlt ist noavatar.png. Dies muss wenn in der Datei angepasst werden, wenn es bei euch anders heißt.  
Bitte gebt als Standardauswahl für das Geschlecht entweder **Keine Auswahl** oder **keine Auswahl** an. Beide Varianten werden im Plugin abgefangen. Habt ihr etwas anderes, müsst ihr es in der Datei abändern.
<br /> <br />

## neue Templates
- groupoverview 	
- groupoverview_bit 	
- groupoverview_gender 	
- groupoverview_- group 	
- groupoverview_index

## css
groupoverview.css
```
.groupview_flex{
	display: flex;
	flex-wrap: wrap;
	align-items: center;
}

.groupview_box{
	width: 25%;
	margin: 10px;
	text-align: center;	
}

.groupview_charaname{
	font-size: 18px;
	margin: 2px auto;
	text-align:center;
}

.groupview_player{
	font-size: 11px;
	margin: 5px auto;
}

.groupview_avatar{
	margin: 5px auto;	
}

.groupview_info{
		background: #0072BC;
		text-align: center;
	font-size: 10px;
	color: #fff;
	padding:  5px;
	margin: 2px auto;
}

.groupview_nochara{
	text-align: center;
	width: 100%;
	padding: 10px;
}
```
