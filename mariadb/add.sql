insert into login (login,acctid) values ('user1',6);
insert into login (login,acctid) values ('user2',9);

insert into passwd (date,pwd,loginid) values (timestamp('2020-09-01 20:45:00'),'nudge nudge',15);
insert into passwd (date,pwd,loginid) values (timestamp('2020-09-01 20:46:00'),'wink wink',15);
insert into passwd (date,pwd,loginid) values (timestamp('2020-08-31 20:47:00'),'ha ha',16);

insert into hint (hint,date,loginid) values ('let me in', timestamp('2020-08-25'),15);
insert into hint (hint,date,loginid) values ('please??', timestamp('2020-08-27'),15);
insert into hint (hint,date,loginid) values ('come on!', timestamp('2020-08-29'),16);

#select g.name,g.note,a.name,url,login,l.id from aGroup g
# inner join aAcct a on g.id=a.groupid
# inner join login l on a.id=l.acctid;



#select g.name,g.note,a.name,url,login,l.id,hint from aGroup g
#inner join aAcct a on g.id=a.groupid
#inner join login l on a.id=l.acctid;
#inner join passwd p on l.id=p.loginid;

