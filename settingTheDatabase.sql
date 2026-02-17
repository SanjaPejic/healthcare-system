DROP TABLE IF EXISTS Prescription;
DROP TABLE IF EXISTS Appointment;
DROP TABLE IF EXISTS Medication;
DROP TABLE IF EXISTS Staff;
DROP TABLE IF EXISTS Patient;


CREATE TABLE Patient(
	pID INTEGER NOT NULL,
	pName VARCHAR(255) NOT NULL,
	pAddress VARCHAR(255) NOT NULL,
	pDOB DATE NOT NULL,
	pNHSNo INTEGER(6),
	PRIMARY KEY (pID)
);

INSERT INTO Patient (pID, pName, pAddress, pDOB, pNHSNo) VALUES
(1, "Wayne Bow", "The Sidings, Canterbury", "1985-02-13", 2383010),
(2, "Sue Flay", "34 High Street, Maidstone", "1927-11-01", 2923010),
(3, "Mike Drop", "23 Mount Street, Faversham", "1987-05-21", 8408010),
(4, "Sue Flay", "3 The Sidings, Canterbury", "1979-09-01", 5457798);


CREATE TABLE Staff(
	sID INTEGER NOT NULL,
	sType ENUM("GP","Nurse"),
	sName VARCHAR(255),
	PRIMARY KEY (sID)
);

INSERT INTO Staff (sID, sType, sName) VALUES
(1, "Nurse", "Yasser Crimp"),
(2, "Nurse", "Jane Smith"),
(3, "GP", "Jane Jones");


CREATE TABLE Appointment(
	aDate DATE,
	aTime TIME,
	pID INTEGER,
	sID INTEGER,
	PRIMARY KEY (aDate, aTime, pID, sID),
	CONSTRAINT a_fk1 FOREIGN KEY (pID) REFERENCES Patient(pID),
	CONSTRAINT a_fk2 FOREIGN KEY (sID) REFERENCES Staff(sID)
);

INSERT INTO Appointment (aDate, aTime, pID, sID) VALUES
("2024-11-01", "15:40", 1, 2),
("2024-11-01", "09:30", 3, 2),
("2023-10-30", "12:45", 2, 3),
("2024-02-29", "11:10", 2, 1),
("2023-05-12", "14:50", 4, 3);


CREATE TABLE Medication (
	mID INTEGER NOT NULL,
	mName VARCHAR(255),
	mDosage VARCHAR(128),
	PRIMARY KEY (mID)
);

INSERT INTO Medication (mID, mName, mDosage) VALUES
(1, "Atenolol", "50mg"),
(2, "Amitriptyline", "20ml");

CREATE TABLE Prescription(
	pID INTEGER NOT NULL,
	mID INTEGER NOT NULL,
	sID INTEGER NOT NULL,
	prDate DATE,
	prPrice DOUBLE,
	PRIMARY KEY (pID, mID, sID, prDate),
	CONSTRAINT pr_fk1 FOREIGN KEY (pID) REFERENCES Patient(pID),
	CONSTRAINT pr_fk2 FOREIGN KEY (sID) REFERENCES Staff(sID),
	CONSTRAINT pr_fk3 FOREIGN KEY (mID) REFERENCES Medication(mID)
);


INSERT INTO Prescription (pID, mID, sID, prDate, prPrice) VALUES
(3, 2, 2, "2024-11-01", 9.80),
(2, 1, 1, "2024-02-29", 4.50),
(2, 2, 1, "2024-02-29", 9.80),
(1, 1, 2, "2023-11-01", 9.00),
(4, 1, 3, "2023-05-19", 4.50);
