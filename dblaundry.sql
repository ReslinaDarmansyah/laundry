/*
SQLyog Ultimate v8.55 
MySQL - 8.0.30 : Database - dblaundry
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dblaundry` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `dblaundry`;

/*Table structure for table `jenis_laundry` */

DROP TABLE IF EXISTS `jenis_laundry`;

CREATE TABLE `jenis_laundry` (
  `id_jenis` char(10) COLLATE utf8mb4_general_ci NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` int DEFAULT NULL,
  PRIMARY KEY (`id_jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `jenis_laundry` */

insert  into `jenis_laundry`(`id_jenis`,`jenis`,`harga`) values ('J0001','Cuci Setrika Reguler 2 hari',6500),('J0002','Cuci Setrika Reguler 1 Hari',8000),('J0003','Cuci Setrika Express 6 Jam',13000),('J0004','Cuci Setrika Express 2 Jam',20000),('J0005','Cuci Lipat Reguler 1 Hari',5000);

/*Table structure for table `pelanggan` */

DROP TABLE IF EXISTS `pelanggan`;

CREATE TABLE `pelanggan` (
  `id_pelanggan` char(10) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_pelanggan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat_pelanggan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hp_pelanggan` char(12) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `pelanggan` */

insert  into `pelanggan`(`id_pelanggan`,`nama_pelanggan`,`alamat_pelanggan`,`hp_pelanggan`) values ('P001','Nurly Syaaini','Sungai Beremas','089561806103'),('P002','Shandra','Khatib Sulaiman','08938349835'),('P003','Jaya','Olo Ladang','08696969696'),('P004','Rara','Pasaman','089787887');

/*Table structure for table `pengeluaran` */

DROP TABLE IF EXISTS `pengeluaran`;

CREATE TABLE `pengeluaran` (
  `id_keluar` char(10) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  PRIMARY KEY (`id_keluar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `pengeluaran` */

insert  into `pengeluaran`(`id_keluar`,`tanggal`,`keterangan`,`jumlah`) values ('K0001','2025-07-21','Biaya Air',150000),('K0002','2025-08-19','Biaya Lain Lain',50000);

/*Table structure for table `riwayat_status` */

DROP TABLE IF EXISTS `riwayat_status`;

CREATE TABLE `riwayat_status` (
  `id_riwayat` int NOT NULL AUTO_INCREMENT,
  `id_pencucian` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(50) NOT NULL,
  `waktu` datetime NOT NULL,
  PRIMARY KEY (`id_riwayat`),
  KEY `fk_riwayat_pencucian` (`id_pencucian`),
  CONSTRAINT `fk_riwayat_pencucian` FOREIGN KEY (`id_pencucian`) REFERENCES `tabelpencucian` (`id_pencucian`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `riwayat_status` */

insert  into `riwayat_status`(`id_riwayat`,`id_pencucian`,`status`,`waktu`) values (41,'TR25072501','Di Terima','2025-07-25 11:19:34'),(42,'TR25072502','Di Terima','2025-07-25 11:19:49'),(43,'TR25072503','Di Terima','2025-07-25 11:25:08'),(44,'TR25072501','Di Cuci','2025-07-25 11:25:22'),(45,'TR25072501','Di Setrika','2025-07-25 12:18:21'),(46,'TR25072501','Di Lipat','2025-07-25 14:09:22'),(47,'TR25072501','Selesai','2025-07-25 14:42:01'),(48,'TR25072501','Di Ambil','2025-07-25 14:43:25'),(49,'TR25072502','Di Cuci','2025-07-25 14:48:51'),(50,'TR25072502','Di Setrika','2025-07-25 14:49:18'),(51,'TR25072502','Di Lipat','2025-07-25 14:49:39'),(52,'TR25072502','Selesai','2025-07-25 14:49:56'),(53,'TR25072502','Di Ambil','2025-07-25 14:50:11'),(56,'TR25072503','Di Cuci','2025-07-28 09:39:42');

/*Table structure for table `tabelpencucian` */

DROP TABLE IF EXISTS `tabelpencucian`;

CREATE TABLE `tabelpencucian` (
  `id_pencucian` char(10) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pelanggan` char(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_jenis` char(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl_masuk` date DEFAULT NULL,
  `tgl_diambil` date DEFAULT NULL,
  `berat_cucian` double DEFAULT NULL,
  `total_harga` double DEFAULT NULL,
  `status_cucian` char(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_pencucian`),
  KEY `FK_id_jenis` (`id_jenis`),
  KEY `FK_tabelpencucian` (`id_pelanggan`),
  CONSTRAINT `FK_id_jenis` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_laundry` (`id_jenis`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `FK_tabelpencucian` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `tabelpencucian` */

insert  into `tabelpencucian`(`id_pencucian`,`id_pelanggan`,`id_jenis`,`tgl_masuk`,`tgl_diambil`,`berat_cucian`,`total_harga`,`status_cucian`) values ('TR25072501','P001','J0001','2025-07-25','2025-07-25',2,13000,'Di Ambil'),('TR25072502','P002','J0003','2025-07-25','2025-07-25',1,13000,'Di Ambil'),('TR25072503','P003','J0005','2025-07-25','0000-00-00',3,15000,'Di Cuci');

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama_user` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `level_user` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reset_token` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `user` */

insert  into `user`(`id_user`,`nama_user`,`username`,`email`,`password`,`level_user`,`reset_token`) values (4,'reslina','reslinaja','reslinadarmansyah15@gmail.com','$2y$10$vY.kWDnXo3XUosPp3u2msOR/Cho/rtCifoP9A8ZULMQy6sx/PLgHS','Admin',NULL),(5,'Jefri','muhammadjefri','mrjefflaundry1@gmail.com','$2y$10$dipUDigRM703eJ7ods6SYOe73MRcsLoK7sesExzcVOl9QmAokw43G','Pemilik',NULL);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
