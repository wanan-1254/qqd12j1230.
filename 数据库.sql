-- MySQL dump 10.13  Distrib 5.6.50, for Linux (x86_64)
--
-- Host: localhost    Database: 11
-- ------------------------------------------------------
-- Server version	5.6.50-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `95_admin_new`
--

DROP TABLE IF EXISTS `95_admin_new`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_admin_new` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `px` varchar(10) DEFAULT '1',
  `t` varchar(1) DEFAULT NULL COMMENT '1标题类型/2文章类型',
  `bt` varchar(255) DEFAULT NULL,
  `text` text,
  `ys` varchar(20) DEFAULT NULL,
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `zt` varchar(1) DEFAULT '1',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_admin_new`
--

LOCK TABLES `95_admin_new` WRITE;
/*!40000 ALTER TABLE `95_admin_new` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_admin_new` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_chaoji`
--

DROP TABLE IF EXISTS `95_chaoji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_chaoji` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `zf_url` varchar(50) DEFAULT NULL COMMENT '易支付API（广告：牛角源码www.njymz.com）',
  `zf_id` varchar(50) DEFAULT NULL COMMENT '易支付id',
  `zf_key` varchar(100) DEFAULT NULL COMMENT '易支付key',
  `wx_zf` varchar(1) DEFAULT '1' COMMENT '1开启/2关闭',
  `qq_zf` varchar(1) DEFAULT '1',
  `zfb_zf` varchar(1) DEFAULT '1',
  `jsy_api` varchar(100) DEFAULT NULL COMMENT '极速云接口',
  `jsy_pid` varchar(20) DEFAULT NULL COMMENT '极速云pid',
  `jsy_key` varchar(100) DEFAULT NULL COMMENT '极速云key',
  `sm_api` varchar(100) DEFAULT NULL COMMENT '实名接口',
  `sm_id` varchar(20) DEFAULT NULL,
  `sm_key` varchar(100) DEFAULT NULL,
  `qt_dl_jg` decimal(10,2) DEFAULT '0.00' COMMENT '青铜代理成本',
  `by_dl_jg` decimal(10,2) DEFAULT '0.00' COMMENT '白银代理成本',
  `zs_dl_jg` decimal(10,2) DEFAULT '0.00' COMMENT '钻石代理成本',
  `zz_cb` decimal(10,2) DEFAULT '288.00' COMMENT '主站成本',
  `pj_cb` decimal(10,2) DEFAULT '20.00' COMMENT '普及分站成本',
  `zy_cb` decimal(10,2) DEFAULT '28.00' COMMENT '专业分站成本',
  `zx_cb` decimal(10,2) DEFAULT '38.00' COMMENT '尊享分站成本',
  `ut_cb_y` decimal(10,2) DEFAULT '2.20' COMMENT '全套pro 月',
  `ut_cb_n` decimal(10,2) DEFAULT '26.40' COMMENT '全套pro 年',
  `ut_cb_yj` decimal(10,2) DEFAULT '128.00' COMMENT '全套pro 永久',
  `dt_cb_y` decimal(10,2) DEFAULT '1.10' COMMENT '大全套 月',
  `dt_cb_n` decimal(10,2) DEFAULT '13.20' COMMENT '大全套 年',
  `dt_cb_yj` decimal(10,2) DEFAULT '64.00' COMMENT '大全套 永久',
  `kz_cb_y` decimal(10,2) DEFAULT '1.10' COMMENT '签到 月',
  `kz_cb_n` decimal(10,2) DEFAULT '13.20' COMMENT '签到 年',
  `kz_cb_yj` decimal(10,2) DEFAULT '64.00' COMMENT '签到 永久',
  `zl_cb_y` decimal(10,2) DEFAULT '1.50' COMMENT '扩展 月',
  `zl_cb_n` decimal(10,2) DEFAULT '18.00' COMMENT '扩展 年',
  `zl_cb_yj` decimal(10,2) DEFAULT '54.00' COMMENT '扩展 永久',
  `dx_cb_y` decimal(10,2) DEFAULT '0.50' COMMENT '单项 月',
  `dx_cb_n` decimal(10,2) DEFAULT '6.00' COMMENT '单项 年',
  `dx_cb_yj` decimal(10,2) DEFAULT '30.00' COMMENT '单项 永久',
  `tz_cb_y` decimal(10,2) DEFAULT '2.50' COMMENT '签到扩展 月',
  `tz_cb_n` decimal(10,2) DEFAULT '30.00',
  `tz_cb_yj` decimal(10,2) DEFAULT '90.00',
  `sm_jg` decimal(10,2) DEFAULT '1.00',
  `tx_zd` decimal(10,2) DEFAULT '1.00' COMMENT '最低提现',
  `tx_sxf` varchar(255) DEFAULT '3' COMMENT '提现手续费',
  `fc_sm` text,
  `mail_zh` varchar(50) DEFAULT NULL COMMENT '邮箱账号',
  `mail_pass` varchar(255) DEFAULT NULL COMMENT '邮箱密码',
  `wx_pz` varchar(3) DEFAULT '1',
  `qq_pz` varchar(3) DEFAULT '1',
  `zfb_pz` varchar(3) DEFAULT '1',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_chaoji`
--

LOCK TABLES `95_chaoji` WRITE;
/*!40000 ALTER TABLE `95_chaoji` DISABLE KEYS */;
INSERT INTO `95_chaoji` VALUES (1,'翼支付api','翼支付id','翼支付key','1','2','2','https://napi.istt.cn/daigua','极速云PID','极速云KEY','https://napi.istt.cn/smrz','无需添加','无需添加',9999.00,9999.00,8.00,88.00,9999.00,9999.00,9999.00,3.60,38.00,68.00,2.00,18.00,36.00,1.50,13.50,22.50,1.50,13.50,22.50,0.50,10.00,18.00,2.50,22.50,36.00,1.00,20.00,'6','此功能仅对主站站长开放。<br>\n站长可每月月底领取返利余额。<br>\n返利余额=月下单扣费*扶持倍率。<br>\n开通/提高扶持倍率可以联系系统负责人：2715662080','末影代挂','末影代挂','12','12','12');
/*!40000 ALTER TABLE `95_chaoji` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_data`
--

DROP TABLE IF EXISTS `95_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sjzz_id` varchar(100) DEFAULT '1' COMMENT '最顶级主站id',
  `ktsj_id` varchar(100) DEFAULT NULL COMMENT '开通上级id',
  `admin_id` varchar(100) DEFAULT NULL COMMENT '管理员uid',
  `name` varchar(20) DEFAULT '某某代挂' COMMENT '某某代挂',
  `title` varchar(255) DEFAULT NULL COMMENT 'title',
  `keywords` varchar(255) DEFAULT NULL COMMENT 'keywords',
  `description` varchar(255) DEFAULT NULL COMMENT 'description',
  `qq` varchar(12) DEFAULT '123456789' COMMENT '管理员QQ',
  `type` varchar(255) DEFAULT '2' COMMENT '1主站/2普及/3专业/4尊享',
  `price` decimal(10,2) DEFAULT '0.00',
  `u1` varchar(100) NOT NULL DEFAULT '' COMMENT '主域名',
  `u2` varchar(255) DEFAULT NULL COMMENT '备用域名',
  `mb` varchar(2) DEFAULT '1' COMMENT '自定义模板',
  `zhuce` varchar(1) DEFAULT '1' COMMENT '1开启注册/2关闭注册',
  `daili` varchar(1) DEFAULT '1' COMMENT '1开启代理开通/2关闭',
  `xd` varchar(254) DEFAULT '1' COMMENT '1开启下单/2关闭',
  `ktfz` varchar(1) DEFAULT '1' COMMENT '1开启分站开通/2关闭',
  `fj` varchar(1) DEFAULT '1' COMMENT '1正常/2封禁',
  `miyao` varchar(255) DEFAULT NULL COMMENT '全站密钥用于加密或验证',
  `shouhou1` text COMMENT '售后客服',
  `shouhou2` text COMMENT '售后群聊',
  `qt_dl_jg` decimal(10,2) DEFAULT '10.00' COMMENT '青铜代理成本',
  `by_dl_jg` decimal(10,2) DEFAULT '20.00' COMMENT '白银代理成本',
  `zs_dl_jg` decimal(10,2) DEFAULT '30.00' COMMENT '钻石代理成本',
  `ut_yh_y` decimal(10,2) DEFAULT '6.00' COMMENT '全套pro 月',
  `ut_yh_n` decimal(10,2) DEFAULT '49.00' COMMENT '全套pro 年',
  `ut_yh_yj` decimal(10,2) DEFAULT '229.00' COMMENT '全套pro 永久',
  `dt_yh_y` decimal(10,2) DEFAULT '4.00' COMMENT '大全套 月',
  `dt_yh_n` decimal(10,2) DEFAULT '29.00' COMMENT '大全套 年',
  `dt_yh_yj` decimal(10,2) DEFAULT '119.00' COMMENT '大全套 永久',
  `kz_yh_y` decimal(10,2) DEFAULT '4.00' COMMENT '签到 月',
  `kz_yh_n` decimal(10,2) DEFAULT '29.00' COMMENT '签到 年',
  `kz_yh_yj` decimal(10,2) DEFAULT '119.00' COMMENT '签到 永久',
  `zl_yh_y` decimal(10,2) DEFAULT '1.00' COMMENT '扩展 月',
  `zl_yh_n` decimal(10,2) DEFAULT '12.00' COMMENT '扩展 年',
  `zl_yh_yj` decimal(10,2) DEFAULT '36.00' COMMENT '扩展 永久',
  `dx_yh_y` decimal(10,2) DEFAULT '2.00' COMMENT '单项 月',
  `dx_yh_n` decimal(10,2) DEFAULT '10.00' COMMENT '单项 年',
  `dx_yh_yj` decimal(10,2) DEFAULT '51.00' COMMENT '单项 永久',
  `tz_yh_y` decimal(10,2) DEFAULT '2.50' COMMENT '签到扩展 月',
  `tz_yh_n` decimal(10,2) DEFAULT '30.00',
  `tz_yh_yj` decimal(10,2) DEFAULT '90.00',
  `fz_pj_cb` varchar(20) DEFAULT '1.03' COMMENT '普及版代挂成本',
  `fz_zy_cb` varchar(20) DEFAULT '1.02' COMMENT '专业版代挂成本',
  `fz_zx_cb` varchar(20) DEFAULT '1.01' COMMENT '尊享版代挂成本',
  `dl_qt_cb` varchar(20) DEFAULT '1.03' COMMENT '青铜代理提卡成本',
  `dl_by_cb` varchar(20) DEFAULT '1.02' COMMENT '白银',
  `dl_zs_cb` varchar(20) DEFAULT '1.01' COMMENT '钻石',
  `pj_cb` decimal(10,2) DEFAULT '20.00' COMMENT '普及分站成本',
  `zy_cb` decimal(10,2) DEFAULT '28.00' COMMENT '专业分站成本',
  `zx_cb` decimal(10,2) DEFAULT '38.00' COMMENT '尊享分站成本',
  `zz_cb` decimal(10,2) DEFAULT '288.00' COMMENT '主站成本',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `fuchi_time` varchar(50) DEFAULT '2021-01-01',
  `fuchi_bl` varchar(3) DEFAULT '0',
  `api_qx` varchar(1) DEFAULT '0' COMMENT '0关/1开/api权限',
  `api_key` varchar(100) DEFAULT NULL COMMENT 'api密钥',
  `jy_id` varchar(100) DEFAULT NULL,
  `jy_key` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1039 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_data`
--

LOCK TABLES `95_data` WRITE;
/*!40000 ALTER TABLE `95_data` DISABLE KEYS */;
INSERT INTO `95_data` VALUES (1000,'1000',NULL,'1000','末影代挂','末影代挂','末影代挂','末影代挂','2715662080','1',0.00,'m.coybr.cn','m.coybr.cn','1','1','1','1','1','1','pOQkuA5jkG4lR9U0ZdtRcFLnMawpqLCo','末影代挂','末影代挂',9999.00,9999.00,99999999.99,8.00,50.00,158.00,4.00,30.00,78.00,2.50,18.00,48.00,2.00,18.00,30.00,1.00,8.00,20.00,4.00,30.00,80.00,'10','10','1.1','10','10','9',9999.00,9999.00,9999.00,168.00,'2021-08-23','2021-08-23 22:56:34','2021-11-30','100','1','IFpMxFK1PZeR7S7a4uo5eFq8oTHNDGlr','1','2');
/*!40000 ALTER TABLE `95_data` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_dd`
--

DROP TABLE IF EXISTS `95_dd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_dd` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `user` varchar(20) DEFAULT NULL,
  `ddh` varchar(100) DEFAULT NULL COMMENT '订单号',
  `t` varchar(10) DEFAULT NULL COMMENT '支付方式',
  `price` decimal(10,2) DEFAULT '0.00' COMMENT '充值金额',
  `t1` varchar(50) DEFAULT NULL COMMENT '时间',
  `zt` varchar(1) DEFAULT '1' COMMENT '1未付款/2成功',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1010 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_dd`
--

LOCK TABLES `95_dd` WRITE;
/*!40000 ALTER TABLE `95_dd` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_dd` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_fzdd`
--

DROP TABLE IF EXISTS `95_fzdd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_fzdd` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `user` varchar(50) DEFAULT NULL,
  `ddh` varchar(100) DEFAULT NULL,
  `lx` varchar(1) DEFAULT NULL,
  `did` varchar(20) DEFAULT NULL,
  `url` varchar(50) DEFAULT NULL,
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `zt` varchar(1) DEFAULT '2',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_fzdd`
--

LOCK TABLES `95_fzdd` WRITE;
/*!40000 ALTER TABLE `95_fzdd` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_fzdd` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_hd`
--

DROP TABLE IF EXISTS `95_hd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_hd` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `uid` int(10) DEFAULT NULL COMMENT '站点标识',
  `user` int(10) DEFAULT NULL COMMENT '所属用户',
  `rid` varchar(20) DEFAULT NULL COMMENT '极速云订单号',
  `mid` varchar(20) DEFAULT NULL COMMENT '本站订单号',
  `qqs` varchar(11) DEFAULT NULL COMMENT '订单来源qq',
  `xm` varchar(10) DEFAULT NULL COMMENT '赠送项目',
  `num` int(10) DEFAULT NULL COMMENT '赠送时常',
  `unit` varchar(10) DEFAULT NULL COMMENT '时常单位',
  `t1` varchar(50) DEFAULT NULL COMMENT '创建时间',
  `t2` varchar(50) DEFAULT NULL COMMENT '兑换时间',
  `zt` varchar(50) DEFAULT '1' COMMENT '状态 1未兑换/2已兑换',
  `dhqq` varchar(11) DEFAULT NULL COMMENT '兑换qq',
  `dhyh` varchar(11) DEFAULT NULL COMMENT '兑换用户',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_hd`
--

LOCK TABLES `95_hd` WRITE;
/*!40000 ALTER TABLE `95_hd` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_hd` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_htyejl`
--

DROP TABLE IF EXISTS `95_htyejl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_htyejl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `t` varchar(1) DEFAULT '1' COMMENT '1增/2减',
  `lx` varchar(1) DEFAULT '1' COMMENT '1普通操作/2代挂',
  `c1` decimal(10,2) DEFAULT NULL COMMENT '操作前',
  `c2` decimal(10,2) DEFAULT NULL COMMENT '操作后',
  `c3` decimal(10,2) DEFAULT NULL COMMENT '操作金额',
  `ms` varchar(255) DEFAULT NULL COMMENT '描述',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1697 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_htyejl`
--

LOCK TABLES `95_htyejl` WRITE;
/*!40000 ALTER TABLE `95_htyejl` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_htyejl` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_hz`
--

DROP TABLE IF EXISTS `95_hz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_hz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hz` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_hz`
--

LOCK TABLES `95_hz` WRITE;
/*!40000 ALTER TABLE `95_hz` DISABLE KEYS */;
INSERT INTO `95_hz` VALUES (9,'coybr.cn');
/*!40000 ALTER TABLE `95_hz` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_km`
--

DROP TABLE IF EXISTS `95_km`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_km` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `user` varchar(20) DEFAULT NULL,
  `km` varchar(255) DEFAULT NULL COMMENT '卡密',
  `lx` varchar(50) DEFAULT NULL COMMENT '代挂项目',
  `sc` varchar(20) DEFAULT '0' COMMENT '时长',
  `dw` varchar(10) DEFAULT NULL COMMENT '时长单位',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `t3` varchar(50) DEFAULT NULL COMMENT '使用',
  `t4` varchar(50) DEFAULT NULL COMMENT '使用',
  `syz` varchar(100) DEFAULT NULL COMMENT '使用者',
  `yzq` varchar(20) DEFAULT NULL COMMENT '使用qq',
  `zt` varchar(1) DEFAULT '1' COMMENT '1未使用/2已使用',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=85 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_km`
--

LOCK TABLES `95_km` WRITE;
/*!40000 ALTER TABLE `95_km` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_km` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_new`
--

DROP TABLE IF EXISTS `95_new`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_new` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `px` varchar(255) DEFAULT '1' COMMENT '排序',
  `lx` varchar(1) DEFAULT '1' COMMENT '1用户/2代理/3后台/',
  `t` varchar(255) DEFAULT NULL COMMENT '标题',
  `text` text COMMENT '内容',
  `ys` varchar(20) DEFAULT NULL,
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `zt` varchar(1) DEFAULT '1' COMMENT '1显示/2隐藏',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_new`
--

LOCK TABLES `95_new` WRITE;
/*!40000 ALTER TABLE `95_new` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_new` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_qq`
--

DROP TABLE IF EXISTS `95_qq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_qq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL COMMENT '站点标识',
  `user` varchar(20) DEFAULT NULL,
  `qid` varchar(20) DEFAULT NULL,
  `nick` varchar(100) DEFAULT NULL,
  `qq` varchar(15) DEFAULT NULL,
  `pass` varchar(30) DEFAULT NULL,
  `area` varchar(10) DEFAULT NULL COMMENT '挂机地区',
  `exetm` varchar(10) DEFAULT '00:00' COMMENT '挂机时间',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `zt` varchar(5) DEFAULT '2',
  `cron_zt` varchar(50) DEFAULT '2022-04-27' COMMENT '监听时间',
  `sms` varchar(1) DEFAULT '0',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1430 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_qq`
--

LOCK TABLES `95_qq` WRITE;
/*!40000 ALTER TABLE `95_qq` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_qq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_qqnew`
--

DROP TABLE IF EXISTS `95_qqnew`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_qqnew` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL COMMENT '站点标识',
  `user` varchar(20) DEFAULT NULL,
  `qid` varchar(20) DEFAULT NULL,
  `nick` varchar(100) DEFAULT NULL,
  `qq` varchar(15) DEFAULT NULL,
  `msg` text,
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=3053 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_qqnew`
--

LOCK TABLES `95_qqnew` WRITE;
/*!40000 ALTER TABLE `95_qqnew` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_qqnew` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_smdd`
--

DROP TABLE IF EXISTS `95_smdd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_smdd` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `user` varchar(20) DEFAULT NULL,
  `ddh` varchar(100) DEFAULT NULL COMMENT '订单号',
  `lx` varchar(1) DEFAULT '1' COMMENT '1实名/2后台充值',
  `t` varchar(10) DEFAULT NULL COMMENT '支付方式',
  `price` decimal(10,2) DEFAULT '0.00' COMMENT '充值金额',
  `t1` varchar(50) DEFAULT NULL COMMENT '时间',
  `zt` varchar(1) DEFAULT '1' COMMENT '1未付款/2成功',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=185 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_smdd`
--

LOCK TABLES `95_smdd` WRITE;
/*!40000 ALTER TABLE `95_smdd` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_smdd` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_tx`
--

DROP TABLE IF EXISTS `95_tx`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_tx` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL COMMENT '站点标识',
  `tx_je` decimal(10,2) DEFAULT '0.00' COMMENT '提现金额',
  `tx_bl` varchar(50) DEFAULT NULL COMMENT '提现倍率',
  `tx_sxf` decimal(10,2) DEFAULT '0.00' COMMENT '手续费',
  `tx_dz` decimal(10,2) DEFAULT '0.00' COMMENT '实际提现',
  `tx_zh` varchar(50) DEFAULT NULL COMMENT '提现账号',
  `tx_sm` varchar(50) DEFAULT NULL COMMENT '提现实名',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `zt` varchar(1) DEFAULT '1' COMMENT '1未处理/2已处理/3驳回',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_tx`
--

LOCK TABLES `95_tx` WRITE;
/*!40000 ALTER TABLE `95_tx` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_tx` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_user`
--

DROP TABLE IF EXISTS `95_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL COMMENT '站点标识',
  `t` varchar(1) DEFAULT '0' COMMENT '0普通/1站长',
  `user` varchar(20) DEFAULT NULL,
  `pass` varchar(20) DEFAULT NULL,
  `qq` varchar(15) DEFAULT NULL COMMENT '联系QQ',
  `sjh` varchar(11) DEFAULT NULL COMMENT '手机号',
  `price` decimal(10,2) DEFAULT '0.00' COMMENT '余额',
  `daili` varchar(1) DEFAULT '1' COMMENT '1用户/2青铜/3白银/4钻石',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  `sm_zt` varchar(1) DEFAULT '0' COMMENT '0未认证/1已支付',
  `sm_xm` varchar(10) DEFAULT NULL COMMENT '姓名',
  `sm_hm` varchar(50) DEFAULT NULL COMMENT '证件号码',
  `sm_key` varchar(50) DEFAULT NULL COMMENT '实名key',
  `sm_tk` varchar(255) DEFAULT NULL,
  `zt` varchar(1) DEFAULT '1' COMMENT '1正常/2封禁',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1798 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_user`
--

LOCK TABLES `95_user` WRITE;
/*!40000 ALTER TABLE `95_user` DISABLE KEYS */;
INSERT INTO `95_user` VALUES (1000,'1000','1','Admin','Admin','2715662080','',500345.50,'4','2021-07-29','2021-07-29 23:39:20','1','111','111','1111',NULL,'1');
/*!40000 ALTER TABLE `95_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_yhyejl`
--

DROP TABLE IF EXISTS `95_yhyejl`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_yhyejl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `uid` varchar(20) DEFAULT NULL,
  `user` varchar(20) DEFAULT NULL,
  `t` varchar(1) DEFAULT '1' COMMENT '1增/2减',
  `c1` decimal(10,2) DEFAULT NULL COMMENT '操作前',
  `c2` decimal(10,2) DEFAULT NULL COMMENT '操作后',
  `c3` decimal(10,2) DEFAULT NULL COMMENT '操作金额',
  `ms` varchar(255) DEFAULT NULL COMMENT '描述',
  `t1` varchar(50) DEFAULT NULL,
  `t2` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=1671 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_yhyejl`
--

LOCK TABLES `95_yhyejl` WRITE;
/*!40000 ALTER TABLE `95_yhyejl` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_yhyejl` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `95_zf`
--

DROP TABLE IF EXISTS `95_zf`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `95_zf` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ym` varchar(50) DEFAULT NULL,
  `did` varchar(50) DEFAULT NULL,
  `dkey` varchar(50) DEFAULT NULL,
  `bz` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `95_zf`
--

LOCK TABLES `95_zf` WRITE;
/*!40000 ALTER TABLE `95_zf` DISABLE KEYS */;
/*!40000 ALTER TABLE `95_zf` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database '11'
--

--
-- Dumping routines for database '11'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-08-13  2:13:58
