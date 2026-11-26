#
# Oeffnungszeiten: Kategorie als UID (sys_category), Index fuer die Inline-Relation zu tt_address
#
CREATE TABLE tx_address_openinghours (
	category int(11) unsigned DEFAULT '0' NOT NULL,

	KEY address (address)
);
