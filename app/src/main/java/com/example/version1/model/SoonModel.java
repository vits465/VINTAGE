package com.example.version1.model;

import java.io.Serializable;

public class SoonModel implements Serializable {
    public String id;
    public String car_name;
    public String car_pic1;
    public String car_pic2;
    public String car_price;
    public String date;


    public SoonModel(String id, String car_name, String car_pic1, String car_pic2, String car_price, String date) {
        this.id = id;
        this.car_name = car_name;
        this.car_pic1 = car_pic1;
        this.car_pic2 = car_pic2;
        this.car_price = car_price;
        this.date = date;
    }

    public String getId() {
        return id;
    }

    public void setId(String id) {
        this.id = id;
    }

    public String getCar_name() {
        return car_name;
    }

    public void setCar_name(String car_name) {
        this.car_name = car_name;
    }

    public String getCar_pic1() {
        return car_pic1;
    }

    public void setCar_pic1(String car_pic1) {
        this.car_pic1 = car_pic1;
    }

    public String getCar_pic2() {
        return car_pic2;
    }

    public void setCar_pic2(String car_pic2) {
        this.car_pic2 = car_pic2;
    }

    public String getCar_price() {
        return car_price;
    }

    public void setCar_price(String car_price) {
        this.car_price = car_price;
    }

    public String getDate() {
        return date;
    }

    public void setDate(String date) {
        this.date = date;
    }
}