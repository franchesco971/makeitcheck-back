import React, { Component, useState } from "react";
// import Form from "react-validation/build/form";
// import Input from "react-validation/build/input";
// import CheckButton from "react-validation/build/button";

import AuthService from "../services/auth.service";
import { toast } from 'react-toastify';
import { RouteComponentProps } from "react-router";
// import React, { useState } from 'react';

// const required = value => {
//   console.log("c'est required")
//   if (!value) {
//     console.log("et pas de value")
//     return (
//       <div className="alert alert-danger" role="alert">
//         This field is required!
//       </div>
//     );
//   }
// };

interface ChildProps extends RouteComponentProps<any>{
  onLogin: React.Dispatch<React.SetStateAction<boolean>>
}

// export default class Login extends Component {
// const Login: React.FunctionComponent<RouteComponentProps> = ({onLogin, history}) => {
  const Login: React.FC<ChildProps> = ({onLogin, history}) => {
// function Login({onLogin, history}) {

  // const [email, setEmail] = useState("");
  // const [password, setPassword] = useState("")
  const [credentials, setCredentials] = useState({
    email : "",
    password: ""
  })
  const [loading, setLoading] = useState(false);
  const [errorMessage, setErrorMessage] = useState("")

  // console.log(credentials)

  // let required = (value) => {
  //   // console.log("c'est required")
  //   if (!value) {
  //     // console.log("et pas de value")
  //     return (
  //       <div className="alert alert-danger" role="alert">
  //         This field is required!
  //       </div>
  //     );
  //   }
  // };

  // constructor(props) {
  //   super(props);
  //   this.handleLogin = this.handleLogin.bind(this);
  //   // this.onChangeUsername = this.onChangeUsername.bind(this);
  //   this.onChangePassword = this.onChangePassword.bind(this);

  //   this.state = {
  //     // username: "",
  //     // password: "",
  //     loading: false,
  //     message: ""
  //   };
  // };

  

  // onChangeUsername(e) {
  //   this.setState({
  //     username: e.target.value
  //   });
  // }

  // onChangePassword(e) {
  //   this.setState({
  //     password: e.target.value
  //   });
  // }

  // handleLogin(e) {
  //   e.preventDefault();

  //   this.setState({
  //     message: "",
  //     loading: true
  //   });

  //   this.form.validateAll();

  //   if (this.checkBtn.context._errors.length === 0) {
  //     AuthService.login(this.state.username, this.state.password).then(
  //       () => {
  //         this.props.history.push("/profile");
  //         window.location.reload();
  //       },
  //       error => {
  //         console.log(error)
  //         const resMessage =
  //           (error.response &&
  //             error.response.data &&
  //             error.response.data.message) ||
  //           error.message ||
  //           error.toString();

  //         this.setState({
  //           loading: false,
  //           message: resMessage
  //         });
  //       }
  //     );
  //   } else {
  //     this.setState({
  //       loading: false
  //     });
  //   }
  // }

  let handleLogin = async (e: React.SyntheticEvent) =>  {
    e.preventDefault();
  
    // this.setState({
    //   message: "",
    //   loading: true
    // });
    
    setLoading(true)
    // e.target.className += " was-validated";

    try {
      const response = await AuthService.login(credentials)
      setErrorMessage('')
      setLoading(false)
      onLogin(true)
      toast.success("Vous êtes connecté")
      history.replace('/')
    } catch (error) {
      let errorStr = "error"
      // if (error.messages) {
      //   errorStr = error.messages.reduce((error, currentError) => { return currentError + error }, ' ')
      // }
      
      setErrorMessage(errorStr)
      setLoading(false)
    }
    

      // console.log(response)
      // setErrorMessage('')
      setLoading(false)
    // } catch (error) {
    //   console.log("c une erreur 2")
    //   console.log('catch' + error)
    //   setLoading(false)
    // }

    
    // .then(res => {
    //   console.log(res)
    //   return res
    // })
    // .catch(error => console.log(error))
  }

  let changeHandler = ({currentTarget}: React.ChangeEvent<HTMLInputElement>) => {
    // let name = currentTarget.name
    // let value = currentTarget.value
    let {name, value} = currentTarget
    // this.setState({ [event.target.name]: event.target.value });
    setCredentials({...credentials, [name]: value})
  };

  // render() {
  //   return (
  //     <div className="col-md-12">
  //       <div className="card card-container">
  //         <img
  //           src="//ssl.gstatic.com/accounts/ui/avatar_2x.png"
  //           alt="profile-img"
  //           className="profile-img-card"
  //         />

  //         <Form
  //           onSubmit={this.handleLogin}
  //           ref={c => {
  //             this.form = c;
  //           }}
  //         >
  //           <div className="form-group">
  //             <label htmlFor="email">Email</label>
  //             <Input
  //               type="email"
  //               className="form-control"
  //               name="email"
  //               value={this.state.username}
  //               onChange={e => setEmail(e.target.value)}
  //               validations={[required]}
  //             />
  //           </div>

  //           <div className="form-group">
  //             <label htmlFor="password">Password</label>
  //             <Input
  //               type="password"
  //               className="form-control"
  //               name="password"
  //               value={this.state.password}
  //               onChange={this.onChangePassword}
  //               validations={[required]}
  //             />
  //           </div>

  //           <div className="form-group">
  //             <button
  //               className="btn btn-primary btn-block"
  //               disabled={this.state.loading}
  //             >
  //               {this.state.loading && (
  //                 <span className="spinner-border spinner-border-sm"></span>
  //               )}
  //               <span>Login</span>
  //             </button>
  //           </div>

  //           {this.state.message && (
  //             <div className="form-group">
  //               <div className="alert alert-danger" role="alert">
  //                 {this.state.message}
  //               </div>
  //             </div>
  //           )}
  //           <CheckButton
  //             style={{ display: "none" }}
  //             ref={c => {
  //               this.checkBtn = c;
  //             }}
  //           />
  //         </Form>
  //       </div>
  //     </div>
  //   );
  // }

  return (
        <div className="col-md-12">
          <div className="card card-container">
            <img
              src="//ssl.gstatic.com/accounts/ui/avatar_2x.png"
              alt="profile-img"
              className="profile-img-card"
            />
  
            <form
              onSubmit={handleLogin}
              className="needs-validation"
              // ref={c => {
              //   form = c;
              // }}
              noValidate
            >
              <div className="form-group">
                <label htmlFor="email">Email</label>
                <input
                  type="email"
                  className="form-control invalid"
                  name="email"
                  // value={this.state.username}
                  value={credentials.email}
                  onChange={e => changeHandler(e)}
                  required
                />
                <div className="invalid-feedback">Email invalide</div>
              </div>
  
              <div className="form-group">
                <label htmlFor="password">Password</label>
                <input
                  type="password"
                  className="form-control"
                  name="password"
                  // value={this.state.password}
                  // onChange={this.onChangePassword}
                  value={credentials.password}
                  onChange={e => changeHandler(e)}
                  // validations={[required]}
                  required
                />
              </div>
  
              <div className="form-group">
                <button
                  className="btn btn-primary btn-block"
                  disabled={loading}
                  type="submit"
                >
                  {loading && (
                    <span className="spinner-border spinner-border-sm"></span>
                  )}
                  <span>Login</span>
                </button>
              </div>
  
              {errorMessage && (
                <div className="form-group">
                  <div className="alert alert-danger" role="alert">
                    Erreur : {errorMessage}
                  </div>
                </div>
              )}
            </form>
          </div>
        </div>
      );

}

export default Login;