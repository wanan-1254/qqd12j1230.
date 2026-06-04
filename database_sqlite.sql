--

--
-- Table structure for table 95_admin_new
--

DROP TABLE IF EXISTS 95_admin_new;

CREATE TABLE 95_admin_new (
  id INTEGER NOT NULL,
  px varchar(10) DEFAULT '1',
  t varchar(1) DEFAULT NULL,
  bt varchar(255) DEFAULT NULL,
  text text,
  ys varchar(20) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_admin_new
--

--
-- Table structure for table 95_chaoji
--

DROP TABLE IF EXISTS 95_chaoji;

CREATE TABLE 95_chaoji (
  id INTEGER NOT NULL,
  zf_url varchar(50) DEFAULT NULL,
  zf_id varchar(50) DEFAULT NULL,
  zf_key varchar(100) DEFAULT NULL,
  wx_zf varchar(1) DEFAULT '1',
  qq_zf varchar(1) DEFAULT '1',
  zfb_zf varchar(1) DEFAULT '1',
  jsy_api varchar(100) DEFAULT NULL,
  jsy_pid varchar(20) DEFAULT NULL,
  jsy_key varchar(100) DEFAULT NULL,
  sm_api varchar(100) DEFAULT NULL,
  sm_id varchar(20) DEFAULT NULL,
  sm_key varchar(100) DEFAULT NULL,
  qt_dl_jg decimal(10,2) DEFAULT '0.00',
  by_dl_jg decimal(10,2) DEFAULT '0.00',
  zs_dl_jg decimal(10,2) DEFAULT '0.00',
  zz_cb decimal(10,2) DEFAULT '288.00',
  pj_cb decimal(10,2) DEFAULT '20.00',
  zy_cb decimal(10,2) DEFAULT '28.00',
  zx_cb decimal(10,2) DEFAULT '38.00',
  ut_cb_y decimal(10,2) DEFAULT '2.20',
  ut_cb_n decimal(10,2) DEFAULT '26.40',
  ut_cb_yj decimal(10,2) DEFAULT '128.00',
  dt_cb_y decimal(10,2) DEFAULT '1.10',
  dt_cb_n decimal(10,2) DEFAULT '13.20',
  dt_cb_yj decimal(10,2) DEFAULT '64.00',
  kz_cb_y decimal(10,2) DEFAULT '1.10',
  kz_cb_n decimal(10,2) DEFAULT '13.20',
  kz_cb_yj decimal(10,2) DEFAULT '64.00',
  zl_cb_y decimal(10,2) DEFAULT '1.50',
  zl_cb_n decimal(10,2) DEFAULT '18.00',
  zl_cb_yj decimal(10,2) DEFAULT '54.00',
  dx_cb_y decimal(10,2) DEFAULT '0.50',
  dx_cb_n decimal(10,2) DEFAULT '6.00',
  dx_cb_yj decimal(10,2) DEFAULT '30.00',
  tz_cb_y decimal(10,2) DEFAULT '2.50',
  tz_cb_n decimal(10,2) DEFAULT '30.00',
  tz_cb_yj decimal(10,2) DEFAULT '90.00',
  sm_jg decimal(10,2) DEFAULT '1.00',
  tx_zd decimal(10,2) DEFAULT '1.00',
  tx_sxf varchar(255) DEFAULT '3',
  fc_sm text,
  mail_zh varchar(50) DEFAULT NULL,
  mail_pass varchar(255) DEFAULT NULL,
  wx_pz varchar(3) DEFAULT '1',
  qq_pz varchar(3) DEFAULT '1',
  zfb_pz varchar(3) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_chaoji
--

INSERT INTO 95_chaoji VALUES (1,'翼支付api','翼支付id','翼支付key','1','2','2','https://napi.istt.cn/daigua','极速云PID','极速云KEY','https://napi.istt.cn/smrz','无需添加','无需添加',9999.00,9999.00,8.00,88.00,9999.00,9999.00,9999.00,3.60,38.00,68.00,2.00,18.00,36.00,1.50,13.50,22.50,1.50,13.50,22.50,0.50,10.00,18.00,2.50,22.50,36.00,1.00,20.00,'6','此功能仅对主站站长开放。<br>\n站长可每月月底领取返利余额。<br>\n返利余额=月下单扣费*扶持倍率。<br>\n开通/提高扶持倍率可以联系系统负责人：2715662080','末影代挂','末影代挂','12','12','12');

--
-- Table structure for table 95_data
--

DROP TABLE IF EXISTS 95_data;

CREATE TABLE 95_data (
  id INTEGER NOT NULL,
  sjzz_id varchar(100) DEFAULT '1',
  ktsj_id varchar(100) DEFAULT NULL,
  admin_id varchar(100) DEFAULT NULL,
  name varchar(20) DEFAULT '某某代挂',
  title varchar(255) DEFAULT NULL,
  keywords varchar(255) DEFAULT NULL,
  description varchar(255) DEFAULT NULL,
  qq varchar(12) DEFAULT '123456789',
  type varchar(255) DEFAULT '2',
  price decimal(10,2) DEFAULT '0.00',
  u1 varchar(100) NOT NULL DEFAULT '',
  u2 varchar(255) DEFAULT NULL,
  mb varchar(2) DEFAULT '1',
  zhuce varchar(1) DEFAULT '1',
  daili varchar(1) DEFAULT '1',
  xd varchar(254) DEFAULT '1',
  ktfz varchar(1) DEFAULT '1',
  fj varchar(1) DEFAULT '1',
  miyao varchar(255) DEFAULT NULL,
  shouhou1 text,
  shouhou2 text,
  qt_dl_jg decimal(10,2) DEFAULT '10.00',
  by_dl_jg decimal(10,2) DEFAULT '20.00',
  zs_dl_jg decimal(10,2) DEFAULT '30.00',
  ut_yh_y decimal(10,2) DEFAULT '6.00',
  ut_yh_n decimal(10,2) DEFAULT '49.00',
  ut_yh_yj decimal(10,2) DEFAULT '229.00',
  dt_yh_y decimal(10,2) DEFAULT '4.00',
  dt_yh_n decimal(10,2) DEFAULT '29.00',
  dt_yh_yj decimal(10,2) DEFAULT '119.00',
  kz_yh_y decimal(10,2) DEFAULT '4.00',
  kz_yh_n decimal(10,2) DEFAULT '29.00',
  kz_yh_yj decimal(10,2) DEFAULT '119.00',
  zl_yh_y decimal(10,2) DEFAULT '1.00',
  zl_yh_n decimal(10,2) DEFAULT '12.00',
  zl_yh_yj decimal(10,2) DEFAULT '36.00',
  dx_yh_y decimal(10,2) DEFAULT '2.00',
  dx_yh_n decimal(10,2) DEFAULT '10.00',
  dx_yh_yj decimal(10,2) DEFAULT '51.00',
  tz_yh_y decimal(10,2) DEFAULT '2.50',
  tz_yh_n decimal(10,2) DEFAULT '30.00',
  tz_yh_yj decimal(10,2) DEFAULT '90.00',
  fz_pj_cb varchar(20) DEFAULT '1.03',
  fz_zy_cb varchar(20) DEFAULT '1.02',
  fz_zx_cb varchar(20) DEFAULT '1.01',
  dl_qt_cb varchar(20) DEFAULT '1.03',
  dl_by_cb varchar(20) DEFAULT '1.02',
  dl_zs_cb varchar(20) DEFAULT '1.01',
  pj_cb decimal(10,2) DEFAULT '20.00',
  zy_cb decimal(10,2) DEFAULT '28.00',
  zx_cb decimal(10,2) DEFAULT '38.00',
  zz_cb decimal(10,2) DEFAULT '288.00',
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  fuchi_time varchar(50) DEFAULT '2021-01-01',
  fuchi_bl varchar(3) DEFAULT '0',
  api_qx varchar(1) DEFAULT '0',
  api_key varchar(100) DEFAULT NULL,
  jy_id varchar(100) DEFAULT NULL,
  jy_key varchar(100) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_data
--

INSERT INTO 95_data VALUES (1000,'1000',NULL,'1000','末影代挂','末影代挂','末影代挂','末影代挂','2715662080','1',0.00,'m.coybr.cn','m.coybr.cn','1','1','1','1','1','1','pOQkuA5jkG4lR9U0ZdtRcFLnMawpqLCo','末影代挂','末影代挂',9999.00,9999.00,99999999.99,8.00,50.00,158.00,4.00,30.00,78.00,2.50,18.00,48.00,2.00,18.00,30.00,1.00,8.00,20.00,4.00,30.00,80.00,'10','10','1.1','10','10','9',9999.00,9999.00,9999.00,168.00,'2021-08-23','2021-08-23 22:56:34','2021-11-30','100','1','IFpMxFK1PZeR7S7a4uo5eFq8oTHNDGlr','1','2');

--
-- Table structure for table 95_dd
--

DROP TABLE IF EXISTS 95_dd;

CREATE TABLE 95_dd (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  ddh varchar(100) DEFAULT NULL,
  t varchar(10) DEFAULT NULL,
  price decimal(10,2) DEFAULT '0.00',
  t1 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_dd
--

--
-- Table structure for table 95_fzdd
--

DROP TABLE IF EXISTS 95_fzdd;

CREATE TABLE 95_fzdd (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(50) DEFAULT NULL,
  ddh varchar(100) DEFAULT NULL,
  lx varchar(1) DEFAULT NULL,
  did varchar(20) DEFAULT NULL,
  url varchar(50) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '2',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_fzdd
--

--
-- Table structure for table 95_hd
--

DROP TABLE IF EXISTS 95_hd;

CREATE TABLE 95_hd (
  id INTEGER NOT NULL,
  uid INTEGER DEFAULT NULL,
  user INTEGER DEFAULT NULL,
  rid varchar(20) DEFAULT NULL,
  mid varchar(20) DEFAULT NULL,
  qqs varchar(11) DEFAULT NULL,
  xm varchar(10) DEFAULT NULL,
  num INTEGER DEFAULT NULL,
  unit varchar(10) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(50) DEFAULT '1',
  dhqq varchar(11) DEFAULT NULL,
  dhyh varchar(11) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_hd
--

--
-- Table structure for table 95_htyejl
--

DROP TABLE IF EXISTS 95_htyejl;

CREATE TABLE 95_htyejl (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  t varchar(1) DEFAULT '1',
  lx varchar(1) DEFAULT '1',
  c1 decimal(10,2) DEFAULT NULL,
  c2 decimal(10,2) DEFAULT NULL,
  c3 decimal(10,2) DEFAULT NULL,
  ms varchar(255) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_htyejl
--

--
-- Table structure for table 95_hz
--

DROP TABLE IF EXISTS 95_hz;

CREATE TABLE 95_hz (
  id INTEGER NOT NULL,
  hz varchar(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_hz
--

INSERT INTO 95_hz VALUES (9,'coybr.cn');

--
-- Table structure for table 95_km
--

DROP TABLE IF EXISTS 95_km;

CREATE TABLE 95_km (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  km varchar(255) DEFAULT NULL,
  lx varchar(50) DEFAULT NULL,
  sc varchar(20) DEFAULT '0',
  dw varchar(10) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  t3 varchar(50) DEFAULT NULL,
  t4 varchar(50) DEFAULT NULL,
  syz varchar(100) DEFAULT NULL,
  yzq varchar(20) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_km
--

--
-- Table structure for table 95_new
--

DROP TABLE IF EXISTS 95_new;

CREATE TABLE 95_new (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  px varchar(255) DEFAULT '1',
  lx varchar(1) DEFAULT '1',
  t varchar(255) DEFAULT NULL,
  text text,
  ys varchar(20) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_new
--

--
-- Table structure for table 95_qq
--

DROP TABLE IF EXISTS 95_qq;

CREATE TABLE 95_qq (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  qid varchar(20) DEFAULT NULL,
  nick varchar(100) DEFAULT NULL,
  qq varchar(15) DEFAULT NULL,
  pass varchar(30) DEFAULT NULL,
  area varchar(10) DEFAULT NULL,
  exetm varchar(10) DEFAULT '00:00',
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(5) DEFAULT '2',
  cron_zt varchar(50) DEFAULT '2022-04-27',
  sms varchar(1) DEFAULT '0',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_qq
--

--
-- Table structure for table 95_qqnew
--

DROP TABLE IF EXISTS 95_qqnew;

CREATE TABLE 95_qqnew (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  qid varchar(20) DEFAULT NULL,
  nick varchar(100) DEFAULT NULL,
  qq varchar(15) DEFAULT NULL,
  msg text,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_qqnew
--

--
-- Table structure for table 95_smdd
--

DROP TABLE IF EXISTS 95_smdd;

CREATE TABLE 95_smdd (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  ddh varchar(100) DEFAULT NULL,
  lx varchar(1) DEFAULT '1',
  t varchar(10) DEFAULT NULL,
  price decimal(10,2) DEFAULT '0.00',
  t1 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_smdd
--

--
-- Table structure for table 95_tx
--

DROP TABLE IF EXISTS 95_tx;

CREATE TABLE 95_tx (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  tx_je decimal(10,2) DEFAULT '0.00',
  tx_bl varchar(50) DEFAULT NULL,
  tx_sxf decimal(10,2) DEFAULT '0.00',
  tx_dz decimal(10,2) DEFAULT '0.00',
  tx_zh varchar(50) DEFAULT NULL,
  tx_sm varchar(50) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_tx
--

--
-- Table structure for table 95_user
--

DROP TABLE IF EXISTS 95_user;

CREATE TABLE 95_user (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  t varchar(1) DEFAULT '0',
  user varchar(20) DEFAULT NULL,
  pass varchar(20) DEFAULT NULL,
  qq varchar(15) DEFAULT NULL,
  sjh varchar(11) DEFAULT NULL,
  price decimal(10,2) DEFAULT '0.00',
  daili varchar(1) DEFAULT '1',
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  sm_zt varchar(1) DEFAULT '0',
  sm_xm varchar(10) DEFAULT NULL,
  sm_hm varchar(50) DEFAULT NULL,
  sm_key varchar(50) DEFAULT NULL,
  sm_tk varchar(255) DEFAULT NULL,
  zt varchar(1) DEFAULT '1',
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_user
--

INSERT INTO 95_user VALUES (1000,'1000','1','Admin','Admin','2715662080','',500345.50,'4','2021-07-29','2021-07-29 23:39:20','1','111','111','1111',NULL,'1');

--
-- Table structure for table 95_yhyejl
--

DROP TABLE IF EXISTS 95_yhyejl;

CREATE TABLE 95_yhyejl (
  id INTEGER NOT NULL,
  uid varchar(20) DEFAULT NULL,
  user varchar(20) DEFAULT NULL,
  t varchar(1) DEFAULT '1',
  c1 decimal(10,2) DEFAULT NULL,
  c2 decimal(10,2) DEFAULT NULL,
  c3 decimal(10,2) DEFAULT NULL,
  ms varchar(255) DEFAULT NULL,
  t1 varchar(50) DEFAULT NULL,
  t2 varchar(50) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_yhyejl
--

--
-- Table structure for table 95_zf
--

DROP TABLE IF EXISTS 95_zf;

CREATE TABLE 95_zf (
  id INTEGER NOT NULL,
  ym varchar(50) DEFAULT NULL,
  did varchar(50) DEFAULT NULL,
  dkey varchar(50) DEFAULT NULL,
  bz varchar(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ;

--
-- Dumping data for table 95_zf
--

--
-- Dumping events for database '11'
--

--
-- Dumping routines for database '11'
--
