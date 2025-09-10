package com.example.version1.model;

public class BannerModel {
    public String Id;
    public String btitle;
    public String bpic;
    public String bdesc;

    public BannerModel(String url) {
    }

    public String getId() {
        return Id;
    }

    public void setId(String id) {
        this.Id = id;
    }

    public String getBtitle() {
        return btitle;
    }

    public void setbtitle(String btitle) {
        this.btitle = btitle;
    }

    public String getBpic() {
        return bpic;
    }

    public void setbpic(String Bpic) {
        this.bpic = bpic;
    }

    public String getbdesc() {
        return bdesc;
    }

    public void setbdesc(String bdesc) {
        this.bdesc = bdesc;
    }

    public BannerModel(String id, String btitle, String Bpic, String bdesc) {
        this.Id = id;
        this.btitle = btitle;
        this.bpic = Bpic;
        this.bdesc = bdesc;

    }
}
