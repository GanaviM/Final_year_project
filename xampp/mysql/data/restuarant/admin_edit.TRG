TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER `Audit_ac` AFTER INSERT ON `admin_edit` FOR EACH ROW BEGIN\n        \nIF (NEW.roomtype = \'AC\') THEN\n            INSERT INTO acroom\n\n    SET  \n	roomno = NEW.roomno,\n\n    	roomtype =  NEW.roomtype,\n	\n	price = 900,\n\n	status = \'un book\';\n\n     \n      END IF;\n   \n\nEND' 'CREATE DEFINER=`root`@`localhost` TRIGGER `Audit_delux` AFTER INSERT ON `admin_edit` FOR EACH ROW BEGIN\n     IF ( NEW.roomtype = \'deluxAC\') THEN\n        INSERT INTO deluxacroom\n           SET\n    \n            roomno = NEW.roomno,\n\n            roomtype =  NEW.roomtype,\n\n           price = 1100,\n\n           status = \'un book\';\n      \n            \n      END IF;\n   \n    \n\n    \n\nEND' 'CREATE DEFINER=`root`@`localhost` TRIGGER `Audit_nonac` AFTER INSERT ON `admin_edit` FOR EACH ROW BEGIN\n        \nIF (NEW.roomtype = \'nonAC\') THEN\n            INSERT INTO nonac\n\n    SET  \n	    roomno = NEW.roomno,\n\n    	roomtype =  NEW.roomtype,\n	\n	   price = 700,\n\n	   status = \'un book\';\n\n     \n      END IF;\n   \n\nEND'
sql_modes=524288 524288 524288
definers='root@localhost' 'root@localhost' 'root@localhost'
client_cs_names='utf8mb4' 'utf8mb4' 'utf8mb4'
connection_cl_names='utf8mb4_general_ci' 'utf8mb4_general_ci' 'utf8mb4_general_ci'
db_cl_names='utf8mb4_general_ci' 'utf8mb4_general_ci' 'utf8mb4_general_ci'
created=166740574596 166740574636 166740574650
