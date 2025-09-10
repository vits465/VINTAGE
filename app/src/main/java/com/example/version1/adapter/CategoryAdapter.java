package com.example.version1.adapter;

import com.bumptech.glide.Glide;
import com.example.version1.R;

import android.content.Intent;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;
import com.example.version1.model.*;
import com.example.version1.util.*;

import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;
import com.example.version1.CarActivity;

import java.util.ArrayList;

import de.hdodenhof.circleimageview.CircleImageView;

public class CategoryAdapter extends RecyclerView.Adapter<CategoryAdapter.CViewHolder> {

    ArrayList<CompanyModel> companyModels;
    ArrayList<InputModel> inputModels;

    public CategoryAdapter(ArrayList<CompanyModel> companyModels, ArrayList<InputModel> inputModels) {
        this.companyModels = companyModels;
        this.inputModels = inputModels;
    }

    @NonNull
    @Override
    public CViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(parent.getContext())
                .inflate(R.layout.row_category, parent, false);
        return new CViewHolder(view);

    }

    @Override
    public void onBindViewHolder(@NonNull CViewHolder holder, int position) {
        CompanyModel model=companyModels.get(position);
    holder.tvcaname.setText(companyModels.get(position).getComp_name());
    Glide.with(holder.itemView.getContext()).load(ConstantData.SERVER_ADDRESS_IMG+companyModels.get(position).getComp_pic()).into(holder.imgcat);

    holder.imgcat.setOnClickListener(new View.OnClickListener() {
        @Override
        public void onClick(View v) {
            Intent intent=new Intent(holder.itemView.getContext(), CarActivity.class);
            ArrayList<InputModel> ia=new ArrayList<>();
            for (int i=0;i<inputModels.size();i++){
                    if(model.getComp_name().equals(inputModels.get(i).getCompany())){
                        ia.add(inputModels.get(i));
                    }
            }

            intent.putExtra("cars",ia);
            holder.itemView.getContext().startActivity(intent);
        }
    });
    }

    @Override
    public int getItemCount() {
        return companyModels.size();
    }

    public class CViewHolder extends RecyclerView.ViewHolder {
        CircleImageView imgcat;
        TextView tvcaname;

        public CViewHolder(@NonNull View itemView) {
            super(itemView);
            imgcat=itemView.findViewById(R.id.catimg);
            tvcaname=itemView.findViewById(R.id.catname);
        }
    }
}
