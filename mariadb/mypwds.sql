
create database pwds;
use pwds;
grant all on pwds.* to ptroot@localhost identified by 'R1v3r20ck';

CREATE TABLE aGroup (
        id smallint unsigned not null auto_increment primary key, 
        name varchar(25) not null, 
        note varchar(100)
) auto_increment=1;

create table aAcct (
        id smallint unsigned not null auto_increment primary key,
        name varchar(25) not null,
        url  varchar(50),
        note varchar(100),
        groupid smallint unsigned not null
) auto_increment=1;

create table aAcctNum (
	acctid smallint unsigned not null,
	acctnum char(20),
	routingnum char(20)
);

CREATE TABLE login (
        id smallint unsigned not null auto_increment primary key, 
        login varchar(25) not null,
        acctid smallint unsigned not null
) auto_increment=1;

CREATE TABLE hint (
        loginid smallint unsigned not null,
        date timestamp not null,
        hint varchar(30)
);

CREATE TABLE passwd (
        loginid smallint unsigned not null,
        date timestamp not null,
        pwd varchar(30)
);

grant select on pwds.aGroup to ruser@localhost identified by 're@d0nly';
grant select on pwds.aAcct to  ruser@localhost;
grant select on pwds.login to  ruser@localhost;
grant select on pwds.hint to   ruser@localhost;
grant select on pwds.passwd to puser@localhost identified by '';
grant select on pwds.aAcctNum to puser@localhost;

insert into aGroup (name,note) values ('Online','various online sites' );
insert into aGroup (name,note) values ('Retirement' , 'Retirement account sites' );
insert into aGroup (name,note) values ('Banking' , 'Financial Sites' );
insert into aGroup (name,note) values ('Health' , 'Health company sites' );
insert into aGroup (name,note) values ('Cars' , 'info on cars');
insert into aGroup (name,note) values ('Airlines','Airline/car rental accounts' );


