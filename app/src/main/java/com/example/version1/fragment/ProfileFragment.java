package com.example.version1.fragment;

import android.content.Intent;
import android.os.Bundle;
import android.view.LayoutInflater;
import android.view.View;
import android.view.ViewGroup;
import android.widget.TextView;
import androidx.annotation.NonNull;
import androidx.fragment.app.Fragment;
import com.example.version1.R;
import com.example.version1.activity_aboutus;
import com.example.version1.activity_contactus;
import com.example.version1.activity_my_order;
import com.example.version1.activity_privacypolicy;
import com.example.version1.activity_termcondition;

public class ProfileFragment extends Fragment {

    @Override
    public View onCreateView(@NonNull LayoutInflater inflater, ViewGroup container,
                             Bundle savedInstanceState) {
        View view = inflater.inflate(R.layout.fragment_profile, container, false);

        // Initialize click listeners for all text views
        setupClickListeners(view);

        return view;
    }

    private void setupClickListeners(View view) {
        // My Orders
        view.findViewById(R.id.txtAdd).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_my_order.class)));

        // About Us
        view.findViewById(R.id.txtAboutUs).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_aboutus.class)));

        // Contact Us
        view.findViewById(R.id.txtContactUs).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_contactus.class)));

        // Privacy Policy
        view.findViewById(R.id.txtPrivacyPolicy).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_privacypolicy.class)));

        // Terms & Conditions
        view.findViewById(R.id.txtTermsAndCondi).setOnClickListener(v ->
                startActivity(new Intent(requireActivity(), activity_termcondition.class)));
    }
}
