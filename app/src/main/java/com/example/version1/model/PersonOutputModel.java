package com.example.version1.model;

public class PersonOutputModel {
    boolean status;
    String message;
    PersonModel person;

    public PersonOutputModel(boolean status, String message, PersonModel person) {
        this.status = status;
        this.message = message;
        this.person = person;


    }
    public void setStatus(boolean status) {
        this.status = status;
    }

    public void setMessage(String message) {
        this.message = message;
    }

    public void setPerson(PersonModel person) {
        this.person = person;
    }

    public boolean isStatus() {
        return status;
    }
    

    public String getMessage() {
        return message;
    }

    public PersonModel getPerson() {
        return person;
    }
}
