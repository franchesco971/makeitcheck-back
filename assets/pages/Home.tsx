// import React, {Component} from 'react';
import React, { useState, useEffect } from 'react';
import {Route, Switch,Redirect, Link, withRouter, HashRouter} from 'react-router-dom';
import "../styles/home.css"
// import Profil from './Profil';
import Project from './project/Index';
// import Login from './Login';
import Register from './Register';
import http from '../services/http'
import { API_URL } from '../config'
import Authservice from '../services/auth.service'
import { ToastContainer, toast } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import Profil from './Profil';
import Login from './Login';
import SearchBar from './search/SearchBar';
import Create from './project/Create';
import List from './project/List';
import ContractList from './contract/List';
import RequestList from './request/List';

function Home() {

    const [isOnline, setIsOnline] = useState(Authservice.getIsOnline(Authservice.handleStatusChange));
    
    // let getUsers = async () => {
    //     try {
    //         let result = await http.get(`${API_URL}api/users`, {
    //             params: {}
    //         })

    //         console.log(result)
    //         return result.data  
    //     } catch (error) {
    //         console.log(error)
    //     }
    // }


        return (
            <HashRouter>
               <nav className="navbar navbar-expand-lg navbar-dark bg-dark">
                   <Link className={"navbar-brand"} to={"/"}> Symfony React Project </Link>
                   <div className="collapse navbar-collapse" id="navbarText">
                       <ul className="navbar-nav mr-auto">
                           <li className="nav-item">
                               <Link className={"nav-link"} to={"/project/create"}> Create </Link>
                           </li>
    
                           <li className="nav-item">
                               <Link className={"nav-link"} to={"/profil"}> Profil</Link>
                           </li>
                           <li className="nav-item">
                               <Link className={"nav-link"} to={"/profil/2"}> User 2</Link>
                           </li>
                           <li className="nav-item">
                               <Link className={"nav-link"} to={"/projects"}> Projects</Link>
                           </li>
                           <li className="nav-item">
                               <Link className={"nav-link"} to={"/projects/me"}> My Projects</Link>
                           </li>
                           <li className="nav-item">
                            {
                                isOnline ?
                                <>
                                    <a className="btn btn-primary" onClick={() => {Authservice.logout(); setIsOnline(false)}}>Se deconnecter</a>
                                </>
                                :
                                <>
                                    <Link className={"btn btn-primary"} to={"/login"}>Se connecter</Link>
                                    <Link className={"btn btn-primary ml-1"} to={"/register"}>S'inscrire</Link>
                                </>
                            }
                           </li>
                       </ul>
                        <SearchBar />
                   </div>
               </nav>
                {isOnline && <div>Is logged in 222</div>}
                <Switch>
                    <Redirect exact from="/" to="/" />
                    <Route path="/projects/me" render={props => isOnline ? <List mine={true} {...props} /> : <Redirect to="/login" />} />
                    <Route path="/projects" render={props => isOnline ? <List mine={false} {...props} /> : <Redirect to="/login" />} />
                    <Route path="/project/create" render={props => isOnline ? <Create {...props} /> : <Redirect to="/login" />} />
                    <Route path="/project/update/:id?" render={props => isOnline ? <Create {...props} /> : <Redirect to="/login" />} /> 
                    <Route path="/project/:id/benefits" component={ContractList} />
                    <Route path="/requests/:idContract" component={RequestList} />         
                    {/* <Route path="/project/:id/benefits" render={props => isOnline ? <ContractList mine={false} {...props} /> : <Redirect to="/login" />} /> */}
                    {/* <Route path="/project/:id/benefits/me" render={props => isOnline ? <ContractList mine={true} {...props} /> : <Redirect to="/login" />} /> */}
                    <Route path="/project/:id" render={props => isOnline ? <Project {...props} /> : <Redirect to="/login" />} />
                    <Route path="/register" component={Register} />
                    <Route path="/profil/:id?" render={props => isOnline ? <Profil {...props} /> : <Redirect to="/login" />} />
                    <Route path="/login" render={props => isOnline ? <Redirect to="/profil" /> : <Login onLogin={setIsOnline} {...props} />} />
                    
                </Switch>

                <ToastContainer position="bottom-left"/>
            </HashRouter>
           
        )
}
    
export default Home;