package com.example.version1.adapter;


import android.content.Context;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.ImageView;
import android.widget.TextView;
import androidx.annotation.NonNull;
import androidx.recyclerview.widget.RecyclerView;

import com.bumptech.glide.Glide;
import com.example.version1.R;
import com.example.version1.model.BookingModel;
import java.util.List;

public class BookingAdapter extends RecyclerView.Adapter<BookingAdapter.BookingViewHolder> {

    private Context context;
    private List<BookingModel> bookingList;

    public BookingAdapter(Context context, List<BookingModel> bookingList) {
        this.context = context;
        this.bookingList = bookingList;
    }

    @NonNull
    @Override
    public BookingViewHolder onCreateViewHolder(@NonNull ViewGroup parent, int viewType) {
        View view = LayoutInflater.from(context).inflate(R.layout.row_booking, parent, false);
        return new BookingViewHolder(view);
    }

    @Override
    public void onBindViewHolder(@NonNull BookingViewHolder holder, int position) {
        BookingModel booking = bookingList.get(position);
        holder.TxtRename.setText(booking.getPname());
        holder.TxtPrice.setText(booking.getAmount());
        Glide.with(context).load(booking.getPic1()).into(holder.Oimg);
        holder.imgdel.setOnClickListener(new View.OnClickListener() {
            @Override
            public void onClick(View v) {

                // Handle delete action
            }
        });
    }

    @Override
    public int getItemCount() {
        return bookingList.size();
    }

    public static class BookingViewHolder extends RecyclerView.ViewHolder {
        TextView TxtRename, TxtPrice;
        ImageView Oimg, imgdel;

        public BookingViewHolder(@NonNull View itemView) {
            super(itemView);
            Oimg = itemView.findViewById(R.id.Oimg);
            TxtRename = itemView.findViewById(R.id.TxtRename);
            TxtPrice = itemView.findViewById(R.id.TxtPrice);
            imgdel = itemView.findViewById(R.id.imgdel);

        }
    }
}

